import React, { useState } from 'react';
import { Head, Link, router } from '@inertiajs/react';

export default function Index({
    sections = {},
    activeSection = 'launch-orbit',
    page = 1,
    items = [],
    bookmarks = [],
    bookmarkedIds = [],
}) {
    const [notes, setNotes] = useState({});
    const [editNotes, setEditNotes] = useState(() => {
        const initial = {};
        for (const b of bookmarks) {
            initial[b.id] = b.note ?? '';
        }
        return initial;
    });
    const [busyId, setBusyId] = useState(null);

    const bookmarkedSet = new Set(bookmarkedIds);

    const switchSection = (sectionKey) => {
        router.get('/space', { section: sectionKey, page: 1 }, { preserveState: false });
    };

    const changePage = (nextPage) => {
        router.get('/space', { section: activeSection, page: nextPage }, { preserveState: false });
    };

    const saveBookmark = (item) => {
        setBusyId(item.nasa_id);
        router.post(
            '/bookmarks',
            {
                nasa_id: item.nasa_id,
                section: item.section || activeSection,
                title: item.title,
                image_url: item.image_url,
                note: notes[item.nasa_id] ?? '',
            },
            {
                preserveScroll: true,
                onFinish: () => setBusyId(null),
            }
        );
    };

    const updateNote = (bookmarkId) => {
        setBusyId(bookmarkId);
        router.patch(
            `/bookmarks/${bookmarkId}`,
            { note: editNotes[bookmarkId] ?? '' },
            {
                preserveScroll: true,
                onFinish: () => setBusyId(null),
            }
        );
    };

    const removeBookmark = (bookmarkId) => {
        setBusyId(bookmarkId);
        router.delete(`/bookmarks/${bookmarkId}`, {
            preserveScroll: true,
            onFinish: () => setBusyId(null),
        });
    };

    return (
        <div className="min-h-screen bg-slate-950 text-slate-100 p-6">
            <Head title="Space Explorer" />

            <div className="max-w-6xl mx-auto space-y-8">
                <header className="flex flex-wrap items-center justify-between gap-4 border-b border-slate-800 pb-4">
                    <div>
                        <h1 className="text-2xl font-bold tracking-tight">NASA Space Explorer</h1>
                        <p className="text-sm text-slate-400">
                            Browse NASA imagery and save personal bookmarks with notes.
                        </p>
                    </div>
                    <div className="flex items-center gap-3">
                        <Link
                            href="/todos"
                            className="px-3 py-1.5 rounded bg-slate-800 hover:bg-slate-700 text-sm"
                        >
                            Todos
                        </Link>
                        <Link
                            href="/logout"
                            method="post"
                            as="button"
                            className="px-3 py-1.5 rounded bg-rose-700 hover:bg-rose-600 text-sm"
                        >
                            Logout
                        </Link>
                    </div>
                </header>

                <nav className="flex flex-wrap gap-2">
                    {Object.entries(sections).map(([key, cfg]) => {
                        const active = key === activeSection;
                        return (
                            <button
                                key={key}
                                type="button"
                                onClick={() => switchSection(key)}
                                className={`px-4 py-2 rounded text-sm font-medium ${
                                    active
                                        ? 'bg-indigo-600 text-white'
                                        : 'bg-slate-900 text-slate-300 hover:bg-slate-800'
                                }`}
                            >
                                {cfg.label}
                            </button>
                        );
                    })}
                </nav>

                <section className="space-y-4">
                    <div className="flex items-center justify-between">
                        <h2 className="text-lg font-semibold">
                            {sections[activeSection]?.label ?? 'Archive'} — Page {page}
                        </h2>
                        <div className="flex gap-2">
                            <button
                                type="button"
                                disabled={page <= 1}
                                onClick={() => changePage(page - 1)}
                                className="px-3 py-1 rounded bg-slate-800 disabled:opacity-40 text-sm"
                            >
                                Prev
                            </button>
                            <button
                                type="button"
                                onClick={() => changePage(page + 1)}
                                className="px-3 py-1 rounded bg-slate-800 hover:bg-slate-700 text-sm"
                            >
                                Next
                            </button>
                        </div>
                    </div>

                    <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                        {items.map((item) => {
                            const isSaved = bookmarkedSet.has(item.nasa_id);
                            return (
                                <article
                                    key={item.nasa_id}
                                    className="bg-slate-900 border border-slate-800 rounded-lg overflow-hidden flex flex-col"
                                >
                                    {item.image_url ? (
                                        <img
                                            src={item.image_url}
                                            alt={item.title}
                                            className="h-48 w-full object-cover bg-slate-950"
                                            loading="lazy"
                                        />
                                    ) : (
                                        <div className="h-48 w-full flex items-center justify-center bg-slate-950 text-slate-500 text-xs">
                                            Offline fallback item
                                        </div>
                                    )}
                                    <div className="p-4 flex-1 flex flex-col justify-between gap-3">
                                        <div>
                                            <h3 className="font-semibold text-sm line-clamp-2">
                                                {item.title}
                                            </h3>
                                            {item.description && (
                                                <p className="text-xs text-slate-400 mt-1 line-clamp-3">
                                                    {item.description}
                                                </p>
                                            )}
                                        </div>

                                        <div className="space-y-2">
                                            <input
                                                type="text"
                                                placeholder="Optional note..."
                                                value={notes[item.nasa_id] ?? ''}
                                                onChange={(e) =>
                                                    setNotes((prev) => ({
                                                        ...prev,
                                                        [item.nasa_id]: e.target.value,
                                                    }))
                                                }
                                                className="w-full px-2.5 py-1.5 rounded bg-slate-950 border border-slate-700 text-xs"
                                            />
                                            <button
                                                type="button"
                                                disabled={busyId === item.nasa_id}
                                                onClick={() => saveBookmark(item)}
                                                className={`w-full py-1.5 rounded text-xs font-medium ${
                                                    isSaved
                                                        ? 'bg-emerald-700 hover:bg-emerald-600'
                                                        : 'bg-indigo-600 hover:bg-indigo-500'
                                                }`}
                                            >
                                                {isSaved ? 'Update Bookmark' : 'Bookmark'}
                                            </button>
                                        </div>
                                    </div>
                                </article>
                            );
                        })}
                    </div>
                </section>

                <section className="space-y-3 border-t border-slate-800 pt-6">
                    <h2 className="text-lg font-semibold">Saved Bookmarks ({bookmarks.length})</h2>
                    {bookmarks.length === 0 ? (
                        <p className="text-sm text-slate-400">No bookmarks saved yet.</p>
                    ) : (
                        <div className="space-y-3">
                            {bookmarks.map((b) => (
                                <div
                                    key={b.id}
                                    className="bg-slate-900 border border-slate-800 rounded-lg p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3"
                                >
                                    <div className="space-y-1">
                                        <div className="font-medium text-sm">{b.title}</div>
                                        <div className="text-xs text-slate-400">
                                            {b.section} • {b.nasa_id}
                                        </div>
                                    </div>
                                    <div className="flex flex-wrap items-center gap-2">
                                        <input
                                            type="text"
                                            value={editNotes[b.id] ?? ''}
                                            onChange={(e) =>
                                                setEditNotes((prev) => ({
                                                    ...prev,
                                                    [b.id]: e.target.value,
                                                }))
                                            }
                                            placeholder="Note..."
                                            className="px-2.5 py-1.5 rounded bg-slate-950 border border-slate-700 text-xs"
                                        />
                                        <button
                                            type="button"
                                            disabled={busyId === b.id}
                                            onClick={() => updateNote(b.id)}
                                            className="px-3 py-1.5 rounded bg-slate-700 hover:bg-slate-600 text-xs"
                                        >
                                            Save Note
                                        </button>
                                        <button
                                            type="button"
                                            disabled={busyId === b.id}
                                            onClick={() => removeBookmark(b.id)}
                                            className="px-3 py-1.5 rounded bg-rose-700 hover:bg-rose-600 text-xs"
                                        >
                                            Remove
                                        </button>
                                    </div>
                                </div>
                            ))}
                        </div>
                    )}
                </section>
            </div>
        </div>
    );
}