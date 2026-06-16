'use client';
import { useState } from 'react';
import { useMutation } from '@tanstack/react-query';

export function LeadCaptureForm({ businessId }) {
  const [formData, setFormData] = useState({ name: '', email: '', country: '', destination: '', budget: '', group_size: 1 });
  const mutation = useMutation({
    mutationFn: async (data) => {
      const res = await fetch('/api/leads', { method: 'POST', body: JSON.stringify({ ...data, business_id: businessId }) });
      return res.json();
    },
    onSuccess: () => alert('Lead sent! Business will contact you.'),
  });
  const handleSubmit = (e) => {
    e.preventDefault();
    mutation.mutate(formData);
  };
  return (
    <form onSubmit={handleSubmit} className="space-y-4">
      <input type="text" placeholder="Name" className="border p-2 w-full" onChange={e => setFormData({...formData, name: e.target.value})} required />
      <input type="email" placeholder="Email" className="border p-2 w-full" onChange={e => setFormData({...formData, email: e.target.value})} required />
      <input type="text" placeholder="Country" className="border p-2 w-full" onChange={e => setFormData({...formData, country: e.target.value})} required />
      <input type="text" placeholder="Destination" className="border p-2 w-full" onChange={e => setFormData({...formData, destination: e.target.value})} required />
      <button type="submit" className="bg-green-600 text-white px-4 py-2 rounded">Get Best Deal</button>
    </form>
  );
}
