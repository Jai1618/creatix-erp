import { useState, useCallback } from 'react';
import { router } from '@inertiajs/react';

/**
 * useAdminCrud — Reusable hook for all admin CRUD pages.
 *
 * Code Reusability: Eliminates duplicate state + handler logic across
 * HeroSlides, Testimonials, FAQs, Gallery admin pages.
 *
 * DRY Principle: One hook to rule them all.
 *
 * @param {string} routePrefix  - e.g. 'admin.website.hero-slides'
 * @param {Array}  initialData  - Initial items from Inertia props
 */
export function useAdminCrud({ routePrefix, initialData = [] }) {
    const [items, setItems]       = useState(initialData);
    const [modalOpen, setModalOpen] = useState(false);
    const [editItem, setEditItem]   = useState(null);     // null = creating new
    const [isLoading, setIsLoading] = useState(false);
    const [flash, setFlash]         = useState(null);

    // ─── Modal Controls ───────────────────────────────────────────────────────

    const openAdd = useCallback(() => {
        setEditItem(null);
        setModalOpen(true);
    }, []);

    const openEdit = useCallback((item) => {
        setEditItem(item);
        setModalOpen(true);
    }, []);

    const closeModal = useCallback(() => {
        setModalOpen(false);
        setEditItem(null);
    }, []);

    // ─── CRUD Handlers ────────────────────────────────────────────────────────

    /**
     * Create a new item — POST to store route.
     */
    const handleStore = useCallback((data, onSuccess) => {
        setIsLoading(true);
        router.post(route(`${routePrefix}.store`), data, {
            onSuccess: () => {
                closeModal();
                onSuccess?.();
                setFlash({ type: 'success', message: 'Created successfully!' });
            },
            onError: (errors) => setFlash({ type: 'error', message: Object.values(errors)[0] }),
            onFinish: () => setIsLoading(false),
            preserveScroll: true,
        });
    }, [routePrefix, closeModal]);

    /**
     * Update existing item — PUT to update route.
     */
    const handleUpdate = useCallback((id, data, onSuccess) => {
        setIsLoading(true);
        router.put(route(`${routePrefix}.update`, id), data, {
            onSuccess: () => {
                closeModal();
                onSuccess?.();
                setFlash({ type: 'success', message: 'Updated successfully!' });
            },
            onError: (errors) => setFlash({ type: 'error', message: Object.values(errors)[0] }),
            onFinish: () => setIsLoading(false),
            preserveScroll: true,
        });
    }, [routePrefix, closeModal]);

    /**
     * Delete an item — DELETE with browser confirm dialog.
     * Optimistic UI: removes from local state immediately.
     */
    const handleDelete = useCallback((id, label = 'this item') => {
        if (!window.confirm(`Are you sure you want to delete ${label}? This cannot be undone.`)) return;

        // Optimistic remove
        setItems(prev => prev.filter(item => item.id !== id));

        router.delete(route(`${routePrefix}.delete`, id), {
            onError: () => {
                // Rollback — reload page to get fresh data
                router.reload({ preserveScroll: true });
                setFlash({ type: 'error', message: 'Delete failed. Please try again.' });
            },
            onSuccess: () => setFlash({ type: 'success', message: 'Deleted successfully.' }),
            preserveScroll: true,
        });
    }, [routePrefix]);

    /**
     * Toggle is_active status inline — PUT with just the flag.
     */
    const handleToggle = useCallback((id, currentStatus) => {
        router.put(route(`${routePrefix}.update`, id), { is_active: !currentStatus }, {
            preserveScroll: true,
        });
    }, [routePrefix]);

    return {
        items,
        modalOpen,
        editItem,
        isLoading,
        flash,
        openAdd,
        openEdit,
        closeModal,
        handleStore,
        handleUpdate,
        handleDelete,
        handleToggle,
    };
}
