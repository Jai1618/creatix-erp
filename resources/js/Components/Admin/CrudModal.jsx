import React, { useEffect } from 'react';
import { X, Loader2 } from 'lucide-react';

/**
 * CrudModal — Reusable modal wrapper for all admin create/edit forms.
 *
 * Code Reusability: One modal shell used across HeroSlides, Testimonials, FAQs, Gallery.
 * OCP: Pass different `children` (form contents) without modifying the modal.
 *
 * Props:
 *   isOpen    - boolean
 *   onClose   - () => void
 *   title     - string
 *   onSubmit  - (e) => void — called on form submit
 *   isLoading - boolean — disables submit button and shows spinner
 *   size      - 'md' | 'lg' | 'xl' (default 'lg')
 *   children  - form fields
 */
export default function CrudModal({
    isOpen,
    onClose,
    title = 'Add Item',
    onSubmit,
    isLoading = false,
    size = 'lg',
    children,
}) {
    // Close on Escape key
    useEffect(() => {
        if (!isOpen) return;
        const handler = (e) => { if (e.key === 'Escape') onClose(); };
        document.addEventListener('keydown', handler);
        return () => document.removeEventListener('keydown', handler);
    }, [isOpen, onClose]);

    // Prevent body scroll when modal open
    useEffect(() => {
        document.body.style.overflow = isOpen ? 'hidden' : '';
        return () => { document.body.style.overflow = ''; };
    }, [isOpen]);

    if (!isOpen) return null;

    const sizeClass = {
        md: 'max-w-lg',
        lg: 'max-w-2xl',
        xl: 'max-w-4xl',
    }[size] ?? 'max-w-2xl';

    return (
        <div
            className="fixed inset-0 z-50 flex items-center justify-center p-4"
            onClick={(e) => { if (e.target === e.currentTarget) onClose(); }}
        >
            {/* Backdrop */}
            <div className="absolute inset-0 bg-black/60 backdrop-blur-sm" />

            {/* Modal Panel */}
            <div className={`relative w-full ${sizeClass} glass-card rounded-2xl shadow-2xl flex flex-col max-h-[90vh]`}>

                {/* Header */}
                <div className="flex items-center justify-between p-5 border-b border-white/5 shrink-0">
                    <h2 className="text-lg font-bold text-white">{title}</h2>
                    <button
                        onClick={onClose}
                        className="p-2 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-colors"
                        disabled={isLoading}
                    >
                        <X className="w-4 h-4" />
                    </button>
                </div>

                {/* Scrollable Body */}
                <form onSubmit={onSubmit} className="flex flex-col flex-1 overflow-hidden">
                    <div className="flex-1 overflow-y-auto p-5 space-y-4">
                        {children}
                    </div>

                    {/* Footer Actions */}
                    <div className="flex items-center justify-end gap-3 p-5 border-t border-white/5 shrink-0">
                        <button
                            type="button"
                            onClick={onClose}
                            disabled={isLoading}
                            className="px-4 py-2 text-sm font-semibold rounded-lg text-slate-400 hover:text-white hover:bg-white/5 border border-white/10 transition-colors disabled:opacity-50"
                        >
                            Cancel
                        </button>
                        <button
                            type="submit"
                            disabled={isLoading}
                            className="flex items-center gap-2 px-5 py-2 text-sm font-semibold rounded-lg bg-indigo-600 hover:bg-indigo-500 text-white transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            {isLoading && <Loader2 className="w-4 h-4 animate-spin" />}
                            {isLoading ? 'Saving...' : 'Save Changes'}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    );
}
