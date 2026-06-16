'use client';
import { useState } from 'react';
import { useQuery } from '@tanstack/react-query';

export function TrekkingSearch() {
  const [filters, setFilters] = useState({ difficulty: '', duration: '', maxAltitude: '' });
  const { data, isLoading } = useQuery({
    queryKey: ['treks', filters],
    queryFn: async () => {
      const res = await fetch(`/api/recommendations?type=trek&difficulty=${filters.difficulty}&duration=${filters.duration}`);
      return res.json();
    },
  });
  return (
    <div>
      <select onChange={e => setFilters({...filters, difficulty: e.target.value})}>
        <option value="">Difficulty</option><option>easy</option><option>moderate</option><option>strenuous</option>
      </select>
      <select onChange={e => setFilters({...filters, duration: e.target.value})}>
        <option value="">Duration (days)</option><option>1-3</option><option>4-7</option><option>8-14</option><option>15+</option>
      </select>
      <div className="grid grid-cols-1 gap-4 mt-4">
        {data?.map(trek => (
          <div key={trek.id} className="border p-4 rounded">
            <h3 className="font-bold">{trek.name}</h3>
            <p>{trek.difficulty} | {trek.duration_days} days | Max altitude: {trek.max_altitude}m</p>
            <button className="bg-blue-600 text-white px-3 py-1 rounded">Book Now</button>
          </div>
        ))}
      </div>
    </div>
  );
}
