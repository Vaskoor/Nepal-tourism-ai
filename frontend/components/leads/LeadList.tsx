'use client';
import { useState } from 'react';
import { useQuery, useMutation } from '@tanstack/react-query';

export function LeadList() {
  const { data, refetch } = useQuery({
    queryKey: ['leads'],
    queryFn: async () => {
      const res = await fetch('/api/leads');
      return res.json();
    },
  });
  const purchaseMutation = useMutation({
    mutationFn: async (leadId) => {
      const res = await fetch(`/api/leads/${leadId}/purchase`, { method: 'POST' });
      return res.json();
    },
    onSuccess: () => refetch(),
  });
  return (
    <div>
      <h2>Leads</h2>
      {data?.data.map(lead => (
        <div key={lead.id} className="border p-2 my-2">
          <div><strong>{lead.name}</strong> – {lead.destination}</div>
          <div>Budget: ${lead.budget}</div>
          {lead.is_premium ? (
            <div className="text-green-600">✅ Verified Lead (Contact: {lead.email})</div>
          ) : (
            <button onClick={() => purchaseMutation.mutate(lead.id)} className="bg-blue-500 text-white px-2 py-1 rounded">
              Unlock Contact (${2.50})
            </button>
          )}
        </div>
      ))}
    </div>
  );
}
