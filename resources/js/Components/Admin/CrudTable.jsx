import React from 'react';
import { Pencil, Trash2, ToggleLeft, ToggleRight, GripVertical } from 'lucide-react';

/**
 * CrudTable — Reusable admin table component for all website content types.
 *
 * Code Reusability: One component used across HeroSlides, Testimonials, FAQs, Gallery.
 * OCP: Pass different `columns` config to extend behavior without modifying this component.
 *
 * Props:
 *   columns     - Array of { key, label, render? } column definitions
 *   data        - Array of row objects
 *   onEdit      - (item) => void
 *   onDelete    - (id, label) => void
 *   onToggle    - (id, currentStatus) => void  (for is_active toggle)
 *   emptyMessage - string shown when data is empty
 *   isLoading   - boolean
 */
export default function CrudTable({
    columns = [],
    data = [],
    onEdit,
    onDelete,
    onToggle,
    emptyMessage = 'No items found. Add one above.',
    isLoading = false,
}) {
    if (isLoading) {
        return (
            <div className="glass-card rounded-xl p-12 text-center">
                <div className="inline-block w-8 h-8 border-2 border-indigo-400 border-t-transparent rounded-full animate-spin" />
                <p className="text-slate-400 text-sm mt-3">Loading...</p>
            </div>
        );
    }

    if (!data.length) {
        return (
            <div className="glass-card rounded-xl p-12 text-center">
                <p className="text-slate-400 text-sm">{emptyMessage}</p>
            </div>
        );
    }

    return (
        <div className="glass-card rounded-xl overflow-hidden">
            <div className="overflow-x-auto">
                <table className="w-full text-sm">
                    <thead>
                        <tr className="border-b border-white/5 bg-white/[0.02]">
                            {columns.map(col => (
                                <th key={col.key} className="px-4 py-3 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider whitespace-nowrap">
                                    {col.label}
                                </th>
                            ))}
                            <th className="px-4 py-3 text-right text-xs font-semibold text-slate-400 uppercase tracking-wider">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-white/[0.04]">
                        {data.map((item) => (
                            <tr key={item.id} className="hover:bg-white/[0.02] transition-colors group">
                                {columns.map(col => (
                                    <td key={col.key} className="px-4 py-3 text-slate-300 align-middle">
                                        {col.render ? col.render(item) : (item[col.key] ?? '—')}
                                    </td>
                                ))}
                                <td className="px-4 py-3 text-right">
                                    <div className="flex items-center justify-end gap-1 opacity-60 group-hover:opacity-100 transition-opacity">
                                        {/* Active Toggle */}
                                        {onToggle && (
                                            <button
                                                onClick={() => onToggle(item.id, item.is_active)}
                                                title={item.is_active ? 'Deactivate' : 'Activate'}
                                                className={`p-1.5 rounded-lg transition-colors ${item.is_active ? 'text-emerald-400 hover:bg-emerald-500/10' : 'text-slate-500 hover:bg-white/5'}`}
                                            >
                                                {item.is_active
                                                    ? <ToggleRight className="w-4 h-4" />
                                                    : <ToggleLeft  className="w-4 h-4" />
                                                }
                                            </button>
                                        )}
                                        {/* Edit */}
                                        {onEdit && (
                                            <button
                                                onClick={() => onEdit(item)}
                                                title="Edit"
                                                className="p-1.5 rounded-lg text-slate-400 hover:text-indigo-400 hover:bg-indigo-500/10 transition-colors"
                                            >
                                                <Pencil className="w-4 h-4" />
                                            </button>
                                        )}
                                        {/* Delete */}
                                        {onDelete && (
                                            <button
                                                onClick={() => onDelete(item.id, item.title || item.name || item.question || 'this item')}
                                                title="Delete"
                                                className="p-1.5 rounded-lg text-slate-400 hover:text-red-400 hover:bg-red-500/10 transition-colors"
                                            >
                                                <Trash2 className="w-4 h-4" />
                                            </button>
                                        )}
                                    </div>
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        </div>
    );
}
