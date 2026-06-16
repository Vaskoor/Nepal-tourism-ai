'use client';
import { useQuery } from '@tanstack/react-query';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';

export default function AdminDashboard() {
  const { data, isLoading } = useQuery({
    queryKey: ['admin-stats'],
    queryFn: async () => {
      const res = await fetch('/api/admin/dashboard');
      return res.json();
    },
  });
  if (isLoading) return <div>Loading...</div>;
  return (
    <div className="p-6 space-y-6">
      <h1 className="text-2xl font-bold">Admin Dashboard</h1>
      <div className="grid grid-cols-1 md:grid-cols-5 gap-4">
        <Card><CardHeader><CardTitle>Users</CardTitle></CardHeader><CardContent>{data.stats.users}</CardContent></Card>
        <Card><CardHeader><CardTitle>Businesses</CardTitle></CardHeader><CardContent>{data.stats.businesses}</CardContent></Card>
        <Card><CardHeader><CardTitle>Active Ads</CardTitle></CardHeader><CardContent>{data.stats.active_ads}</CardContent></Card>
        <Card><CardHeader><CardTitle>Leads (Month)</CardTitle></CardHeader><CardContent>{data.stats.leads_this_month}</CardContent></Card>
        <Card><CardHeader><CardTitle>Revenue</CardTitle></CardHeader><CardContent>${data.stats.revenue}</CardContent></Card>
      </div>
      <div className="grid grid-cols-2 gap-6">
        <div><h2 className="font-bold">Recent Businesses</h2><ul>{data.recent_businesses.map(b => <li key={b.id}>{b.name} - {b.status}</li>)}</ul></div>
        <div><h2 className="font-bold">Recent Leads</h2><ul>{data.recent_leads.map(l => <li key={l.id}>{l.name} → {l.destination}</li>)}</ul></div>
      </div>
    </div>
  );
}
