import React from 'react';
import SalesLayout from '@/Layouts/SalesLayout';

export default function LeadFollowup() {
    return (
        <SalesLayout activePage="leads-followup" pageTitle="Scheduled Follow-ups">
            <div className="max-w-4xl mx-auto space-y-4">
                {[
                    { lead: 'Amit Verma', course: 'Full Stack Dev', date: '25 Jul 2026', time: '11:00 AM', notes: 'Call back regarding fee discount request' },
                    { lead: 'Sonal Kapoor', course: 'Data Science Pro', date: '25 Jul 2026', time: '03:00 PM', notes: 'Send syllabus PDF on WhatsApp' },
                ].map((f, i) => (
                    <div key={i} className="glass-card rounded-xl p-5 flex items-center justify-between">
                        <div>
                            <h4 className="font-bold text-white text-sm">{f.lead}</h4>
                            <p className="text-xs text-slate-400 mt-0.5">{f.course} · {f.notes}</p>
                        </div>
                        <div className="text-right">
                            <div className="text-xs font-bold text-violet-400 font-mono">{f.date} {f.time}</div>
                            <button className="mt-2 px-3 py-1 bg-violet-600 hover:bg-violet-500 text-white text-xs font-bold rounded-lg transition-all">Mark Done</button>
                        </div>
                    </div>
                ))}
            </div>
        </SalesLayout>
    );
}
