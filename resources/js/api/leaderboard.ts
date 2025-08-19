import { Leaderboard } from '@/types';
import { useQuery, UseQueryResult } from '@tanstack/react-query';

const fetchLeaderboard = async () => {
    const res = await fetch('/api/leaderboard'); // backend endpoint
    if (!res.ok) throw new Error('Failed to load leaderboard');
    return res.json();
};
export const useLeaderboard = (refreshIndex: number): UseQueryResult<Leaderboard[], Error> => {
    return useQuery({
        queryKey: ['leaderboard', refreshIndex === 2 ? 2 : refreshIndex],
        queryFn: fetchLeaderboard,
        staleTime: 60_000, // cache 1 min
    });
};
