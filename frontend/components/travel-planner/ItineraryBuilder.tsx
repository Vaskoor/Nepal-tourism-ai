'use client';
import { useState } from 'react';
import { useMutation } from '@tanstack/react-query';

export function ItineraryBuilder() {
  const [params, setParams] = useState({ days: 5, budget: 'medium', travel_style: 'adventure', interests: [], season: 'autumn', group_size: 2, destination: 'Pokhara' });
  const mutation = useMutation({
    mutationFn: async () => {
      const res = await fetch('/api/generate-itinerary', { method: 'POST', body: JSON.stringify(params) });
      return res.json();
    },
  });
  return (
    <div>
      <select onChange={e => setParams({...params, days: parseInt(e.target.value)})}>
        <option>3</option><option>5</option><option>7</option><option>14</option>
      </select>
      <button onClick={() => mutation.mutate()} className="bg-blue-600 text-white p-2">Generate My Trip</button>
      {mutation.data && <pre>{JSON.stringify(mutation.data, null, 2)}</pre>}
    </div>
  );
}
