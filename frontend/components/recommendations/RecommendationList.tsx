'use client';
import { useQuery } from '@tanstack/react-query';
import { useState } from 'react';

export function RecommendationList({ type, lat, lng }) {
  const { data, isLoading } = useQuery({
    queryKey: ['recommendations', type, lat, lng],
    queryFn: async () => {
      const res = await fetch(`/api/recommendations?type=${type}&lat=${lat}&lng=${lng}`);
      return res.json();
    },
  });
  if (isLoading) return <div>Loading...</div>;
  return (
    <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
      {data?.map(item => (
        <div key={item.id} className="border rounded-lg p-4 shadow">
          <h3 className="font-bold">{item.name}</h3>
          <p className="text-sm text-gray-600">{item.description.substring(0, 100)}</p>
          {item.sponsored && <span className="text-xs bg-yellow-200 px-2 rounded">Sponsored</span>}
          <div className="mt-2">⭐ {item.rating_avg}/5 ({item.rating_count} reviews)</div>
        </div>
      ))}
    </div>
  );
}
