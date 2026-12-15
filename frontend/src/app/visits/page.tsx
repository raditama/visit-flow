"use client";

import { useCallback, useEffect, useState } from "react";
import { useRouter } from "next/navigation";
import { api } from "@/lib/api";
import type {
    Activity,
    Entity,
    VisitStatus,
    Segment,
} from "@/types";

export default function VisitsPage() {
    const router = useRouter();

    const [activities, setActivities] = useState<Activity[]>([]);
    const [entities, setEntities] = useState<Entity[]>([]);

    const [search, setSearch] = useState("");
    const [segment, setSegment] = useState("");
    const [status, setStatus] = useState("");
    const [from, setFrom] = useState("");
    const [to, setTo] = useState("");

    const [checking, setChecking] = useState(true);
    const [loading, setLoading] = useState(false);
    const [error, setError] = useState("");
    const [showForm, setShowForm] = useState(false);

    const [entityId, setEntityId] = useState("");
    const [visitDate, setVisitDate] = useState("");
    const [newSegment, setNewSegment] = useState<Segment>("B2G");
    const [saving, setSaving] = useState(false);

    const [updatingId, setUpdatingId] = useState<string | null>(null);

    const [salesName] = useState(() => {
        if (typeof window === "undefined") return "";

        const storedUser = localStorage.getItem("user");

        if (!storedUser) return "";

        try {
            const user = JSON.parse(storedUser);
            return user.name ?? "";
        } catch {
            return "";
        }
    });

    useEffect(() => {
        api("/me")
            .then(() => setChecking(false))
            .catch(() => router.replace("/login"));
    }, [router]);

    const fetchActivities = useCallback(async () => {
        setLoading(true);
        setError("");

        try {
            const params = new URLSearchParams();

            if (search) params.set("search", search);
            if (segment) params.set("segment", segment);
            if (status) params.set("status", status);
            if (from) params.set("from", from);
            if (to) params.set("to", to);

            const response = await api<{ data: Activity[] }>(
                `/activities?${params.toString()}`
            );

            setActivities(response.data);
        } catch (err) {
            setError(
                err instanceof Error ? err.message : "Failed to load visits"
            );
        } finally {
            setLoading(false);
        }
    }, [search, segment, status, from, to]);

    useEffect(() => {
        if (checking) return;

        const loadActivities = async () => {
            await fetchActivities();
        };

        loadActivities();
    }, [checking, fetchActivities]);

    useEffect(() => {
        if (checking) return;

        api<{ data: Entity[] }>("/entities")
            .then((response) => setEntities(response.data))
            .catch((err) => {
                console.error("Failed to load entities:", err);
            });
    }, [checking]);

    async function handleCreate(e: React.FormEvent) {
        e.preventDefault();

        if (!entityId || !visitDate || !newSegment) {
            setError("Please complete all required fields.");
            return;
        }

        setSaving(true);
        setError("");

        try {
            await api("/activities", {
                method: "POST",
                body: JSON.stringify({
                    entityId,
                    segment: newSegment,
                    visitDate,
                }),
            });

            setShowForm(false);
            setEntityId("");
            setVisitDate("");
            setNewSegment("B2G");

            await fetchActivities();
        } catch (err) {
            setError(
                err instanceof Error ? err.message : "Failed to create visit"
            );
        } finally {
            setSaving(false);
        }
    }

    async function handleStatusChange(
        id: string,
        newStatus: VisitStatus
    ) {
        setUpdatingId(id);
        setError("");

        try {
            await api(`/activities/${id}`, {
                method: "PATCH",
                body: JSON.stringify({ status: newStatus }),
            });

            await fetchActivities();
        } catch (err) {
            setError(
                err instanceof Error ? err.message : "Failed to update status"
            );
        } finally {
            setUpdatingId(null);
        }
    }

    async function handleLogout() {
        try {
            await api("/logout", { method: "POST" });
            router.replace("/login");
        } catch (err) {
            setError(
                err instanceof Error ? err.message : "Logout failed"
            );
        }
    }

    if (checking) {
        return (
            <main className="flex min-h-screen items-center justify-center">
                <p className="text-sm text-gray-500">Loading...</p>
            </main>
        );
    }

    return (
        <main className="min-h-screen bg-gray-50">
            {/* Header */}
            <header className="flex items-center justify-between border-b bg-white px-6 py-4">
                <h1 className="text-xl font-bold text-gray-900">
                    Visit Flow
                </h1>

                <button
                    onClick={handleLogout}
                    className="cursor-pointer rounded-lg border px-4 py-2 text-sm hover:bg-gray-100"
                >
                    Logout
                </button>
            </header>

            <div className="mx-auto space-y-6 p-6">
                <div className="flex items-center justify-between">
                    <div>
                        <h2 className="text-2xl font-bold text-gray-900">
                            Visit Plans
                        </h2>
                        <p className="mt-1 text-sm text-gray-500">
                            Manage and monitor visits.
                        </p>
                    </div>

                    <button
                        onClick={() => {
                            setError("");
                            setShowForm(!showForm);
                        }}
                        className="cursor-pointer rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-700"
                    >
                        + Add Visit
                    </button>
                </div>

                {showForm && (
                    <form
                        onSubmit={handleCreate}
                        className="space-y-4 rounded-lg bg-white p-5 shadow-md"
                    >
                        <h3 className="font-semibold text-gray-900">
                            Add Visit Plan
                        </h3>

                        <div className="grid gap-4 md:grid-cols-4">
                            <div>
                                <label className="mb-2 block text-sm font-medium">
                                    Entity
                                </label>
                                <select
                                    value={entityId}
                                    onChange={(e) => {
                                        const selected = entities.find(
                                            (item) => item.id === e.target.value
                                        );

                                        setEntityId(e.target.value);

                                        if (selected) {
                                            setNewSegment(selected.segment);
                                        }
                                    }}
                                    required
                                    className="w-full rounded-lg border px-3 py-2.5 text-sm"
                                >
                                    <option value="">Select entity</option>
                                    {entities.map((entity) => (
                                        <option key={entity.id} value={entity.id}>
                                            {entity.name} ({entity.type})
                                        </option>
                                    ))}
                                </select>
                            </div>

                            <div>
                                <label className="mb-2 block text-sm font-medium">
                                    Sales Name
                                </label>
                                <input
                                    type="text"
                                    value={salesName ?? ""}
                                    disabled
                                    className="w-full rounded-lg border bg-gray-100 px-3 py-2.5 text-sm text-gray-500"
                                />
                            </div>

                            <div>
                                <label className="mb-2 block text-sm font-medium">
                                    Segment
                                </label>
                                <select
                                    value={newSegment}
                                    onChange={(e) =>
                                        setNewSegment(e.target.value as Segment)
                                    }
                                    className="w-full rounded-lg border px-3 py-2.5 text-sm"
                                >
                                    <option value="B2G">B2G</option>
                                    <option value="B2B">B2B</option>
                                </select>
                            </div>

                            <div>
                                <label className="mb-2 block text-sm font-medium">
                                    Visit Date
                                </label>
                                <input
                                    type="date"
                                    value={visitDate}
                                    onChange={(e) => setVisitDate(e.target.value)}
                                    required
                                    className="w-full rounded-lg border px-3 py-2.5 text-sm"
                                />
                            </div>
                        </div>

                        <div className="flex justify-end gap-2">
                            <button
                                type="button"
                                onClick={() => setShowForm(false)}
                                className="cursor-pointer rounded-lg border px-4 py-2 text-sm"
                            >
                                Cancel
                            </button>

                            <button
                                type="submit"
                                disabled={saving}
                                className="cursor-pointer rounded-lg bg-blue-600 px-4 py-2 text-sm text-white disabled:opacity-50"
                            >
                                {saving ? "Saving..." : "Save Visit"}
                            </button>
                        </div>
                    </form>
                )}

                {/* Filters */}
                <section className="space-y-4 rounded-lg bg-white p-5 shadow-md">
                    <h3 className="font-semibold text-gray-900">
                        Search & Filters
                    </h3>

                    <div className="grid gap-3 md:grid-cols-5">
                        <input
                            type="text"
                            placeholder="Search entity name..."
                            value={search}
                            onChange={(e) => setSearch(e.target.value)}
                            className="rounded-lg border px-3 py-2.5 text-sm md:col-span-1"
                        />

                        <select
                            value={segment}
                            onChange={(e) => setSegment(e.target.value)}
                            className="rounded-lg border px-3 py-2.5 text-sm"
                        >
                            <option value="">All Segments</option>
                            <option value="B2G">B2G</option>
                            <option value="B2B">B2B</option>
                        </select>

                        <select
                            value={status}
                            onChange={(e) => setStatus(e.target.value)}
                            className="rounded-lg border px-3 py-2.5 text-sm"
                        >
                            <option value="">All Status</option>
                            <option value="NOT_VISITED">Not Visited</option>
                            <option value="VISITED">Visited</option>
                        </select>

                        <input
                            type="date"
                            value={from}
                            onChange={(e) => setFrom(e.target.value)}
                            className="rounded-lg border px-3 py-2.5 text-sm"
                            title="Start date"
                        />

                        <input
                            type="date"
                            value={to}
                            onChange={(e) => setTo(e.target.value)}
                            className="rounded-lg border px-3 py-2.5 text-sm"
                            title="End date"
                        />
                    </div>

                    <button
                        onClick={() => {
                            setSearch("");
                            setSegment("");
                            setStatus("");
                            setFrom("");
                            setTo("");
                        }}
                        className="cursor-pointer text-sm text-blue-600 hover:underline"
                    >
                        Clear filters
                    </button>
                </section>

                {/* Error */}
                {error && (
                    <div className="rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-600">
                        {error}
                    </div>
                )}

                {/* Activities */}
                <section className="overflow-hidden rounded-lg border bg-white shadow-md">
                    <div className="border-b px-5 py-4">
                        <h3 className="font-semibold text-gray-900">
                            Visit List
                        </h3>
                    </div>

                    {loading ? (
                        <div className="p-10 text-center text-sm text-gray-500">
                            Loading visits...
                        </div>
                    ) : activities.length === 0 ? (
                        <div className="p-10 text-center">
                            <p className="font-medium text-gray-900">
                                No visits found
                            </p>
                            <p className="mt-1 text-sm text-gray-500">
                                Try changing your search or filters.
                            </p>
                        </div>
                    ) : (
                        <div className="overflow-x-auto">
                            <table className="w-full text-left text-sm">
                                <thead className="bg-gray-50 text-gray-500">
                                    <tr>
                                        <th className="px-5 py-3 font-medium">Entity</th>
                                        <th className="px-5 py-3 font-medium">Segment</th>
                                        <th className="px-5 py-3 font-medium">Region</th>
                                        <th className="px-5 py-3 font-medium">Sales</th>
                                        <th className="px-5 py-3 font-medium">Visit Date</th>
                                        <th className="px-5 py-3 font-medium">Status</th>
                                    </tr>
                                </thead>

                                <tbody className="divide-y">
                                    {activities.map((activity) => (
                                        <tr key={activity.id} className="hover:bg-gray-50">
                                            <td className="px-5 py-4">
                                                <p className="font-medium text-gray-900">
                                                    {activity.entity.name}
                                                </p>
                                                <p className="mt-1 text-xs text-gray-500">
                                                    {activity.entity.type}
                                                </p>
                                            </td>

                                            <td className="px-5 py-4">
                                                {activity.segment}
                                            </td>

                                            <td className="px-5 py-4">
                                                {activity.entity.region}
                                            </td>

                                            <td className="px-5 py-4">
                                                {activity.sales.name}
                                            </td>

                                            <td className="whitespace-nowrap px-5 py-4">
                                                {activity.visitDate}
                                            </td>

                                            <td className="px-5 py-4">
                                                <select
                                                    value={activity.status}
                                                    disabled={updatingId === activity.id}
                                                    onChange={(e) =>
                                                        handleStatusChange(
                                                            activity.id,
                                                            e.target.value as VisitStatus
                                                        )
                                                    }
                                                    className={`rounded-lg border px-2 py-1.5 text-xs font-medium disabled:opacity-50 ${activity.status === "VISITED"
                                                        ? "border-green-200 bg-green-50 text-green-700"
                                                        : "border-yellow-200 bg-yellow-50 text-yellow-700"
                                                        }`}
                                                >
                                                    <option value="NOT_VISITED">
                                                        NOT_VISITED
                                                    </option>
                                                    <option value="VISITED">
                                                        VISITED
                                                    </option>
                                                </select>
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    )}
                </section>
            </div>
        </main>
    );
}