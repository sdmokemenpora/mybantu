/**
 * MyBantu SOP Offline Queue (IndexedDB)
 * Menyimpan sementara centang checklist & foto/video kamera live saat sinyal lemah/offline,
 * lalu menyinkronkan otomatis ke server ketika koneksi internet kembali aktif.
 */
(function (window) {
    'use strict';

    const DB_NAME = 'mybantu_sop_offline_db';
    const STORE_NAME = 'pending_actions';
    const DB_VERSION = 1;

    function openDb() {
        return new Promise((resolve, reject) => {
            if (!window.indexedDB) {
                reject(new Error('IndexedDB tidak tersedia di browser ini.'));
                return;
            }
            const req = window.indexedDB.open(DB_NAME, DB_VERSION);
            req.onupgradeneeded = function (event) {
                const db = event.target.result;
                if (!db.objectStoreNames.contains(STORE_NAME)) {
                    db.createObjectStore(STORE_NAME, { keyPath: 'id', autoIncrement: true });
                }
            };
            req.onsuccess = () => resolve(req.result);
            req.onerror = () => reject(req.error);
        });
    }

    async function enqueue(action) {
        const db = await openDb();
        return new Promise((resolve, reject) => {
            const tx = db.transaction(STORE_NAME, 'readwrite');
            tx.objectStore(STORE_NAME).add({
                ...action,
                queuedAt: new Date().toISOString(),
            });
            tx.oncomplete = () => resolve(true);
            tx.onerror = () => reject(tx.error);
        });
    }

    async function getAllPending() {
        const db = await openDb();
        return new Promise((resolve, reject) => {
            const tx = db.transaction(STORE_NAME, 'readonly');
            const req = tx.objectStore(STORE_NAME).getAll();
            req.onsuccess = () => resolve(req.result || []);
            req.onerror = () => reject(req.error);
        });
    }

    async function removeItem(id) {
        const db = await openDb();
        return new Promise((resolve, reject) => {
            const tx = db.transaction(STORE_NAME, 'readwrite');
            tx.objectStore(STORE_NAME).delete(id);
            tx.oncomplete = () => resolve(true);
            tx.onerror = () => reject(tx.error);
        });
    }

    async function syncAll(csrfToken, onProgress) {
        if (!navigator.onLine) {
            return { synced: 0, remaining: (await getAllPending()).length };
        }

        const items = await getAllPending();
        let synced = 0;

        for (const item of items) {
            try {
                let res;
                if (item.type === 'evidence') {
                    const fd = new FormData();
                    fd.append('_token', csrfToken);
                    Object.entries(item.fields || {}).forEach(([k, v]) => {
                        if (v !== null && v !== undefined && v !== '') {
                            fd.append(k, v);
                        }
                    });
                    fd.append('media', item.blob, item.filename || 'sop-capture.jpg');

                    res = await fetch(item.url, {
                        method: 'POST',
                        headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrfToken },
                        body: fd,
                    });
                } else {
                    res = await fetch(item.url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            Accept: 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify(item.payload || {}),
                    });
                }

                if (res.ok) {
                    await removeItem(item.id);
                    synced++;
                    if (typeof onProgress === 'function') {
                        onProgress(synced, items.length);
                    }
                }
            } catch (err) {
                // Tetap simpan di antrean bila koneksi putus lagi
                break;
            }
        }

        const remaining = (await getAllPending()).length;
        return { synced, remaining };
    }

    window.MyBantuSopOfflineQueue = {
        enqueue,
        getAllPending,
        syncAll,
    };
})(window);
