import { useLeaderboard } from '@/api/leaderboard';
import { Spinner } from '@/components/Spinner';
import { Leaderboard } from '@/types';
import { useState } from 'react';

export default function LeaderboardPage() {
    const [refreshIndex] = useState(0);
    const { data, isLoading, error, refetch } = useLeaderboard(refreshIndex);

    if (isLoading) return <Spinner />;
    if (error)
        return (
            <div className="flex h-screen items-center justify-center">
                <h1 className="mb-4 text-xl font-bold">{error.message}</h1>
            </div>
        );

    if (data)
        return (
            <div className="mx-auto max-w-3xl p-4">
                <h1 className="mb-4 text-xl font-bold">Weekly Leaderboard</h1>
                <button
                    className="mb-4 cursor-pointer rounded bg-blue-500 px-4 py-2 text-white hover:bg-blue-600 active:bg-blue-700"
                    onClick={() => refetch()}
                >
                    Refresh
                </button>
                <table className="w-full rounded border border-gray-300">
                    <thead className="bg-gray-100">
                        <tr>
                            <th className="p-2 text-left">Rank</th>
                            <th className="p-2 text-left">Username</th>
                            <th className="p-2 text-right">Total Wagered</th>
                            <th className="p-2 text-right">Net Result</th>
                            <th className="p-2 text-right">Score</th>
                        </tr>
                    </thead>
                    <tbody>
                        {data.map((p: Leaderboard) => (
                            <tr key={p.playerId} className="border-t">
                                <td className="p-2">{p.playerRank}</td>
                                <td className="p-2">{p.username}</td>
                                <td className="p-2 text-right">{p.totalWagered}</td>
                                <td className="p-2 text-right">{p.totalNetResult}</td>
                                <td className="p-2 text-right font-semibold">{p.performanceScore}</td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        );

    return <></>;
}
