'use client';
import { useEffect } from 'react';
import { useBusinessStore } from '@/lib/stores/businessStore';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';

export default function BusinessDashboard() {
  const { stats, leads, ads, fetchDashboard } = useBusinessStore();
  
  useEffect(() => {
    fetchDashboard();
  }, []);
  
  return (
    <div className="p-6 space-y-6">
      <h1 className="text-2xl font-bold">Business Dashboard</h1>
      <div className="grid grid-cols-1 md:grid-cols-4 gap-4">
        <Card><CardHeader><CardTitle>Total Leads</CardTitle></CardHeader><CardContent>{stats.total_leads}</CardContent></Card>
        <Card><CardHeader><CardTitle>New Leads</CardTitle></CardHeader><CardContent>{stats.new_leads}</CardContent></Card>
        <Card><CardHeader><CardTitle>Ad Clicks</CardTitle></CardHeader><CardContent>{stats.total_clicks}</CardContent></Card>
        <Card><CardHeader><CardTitle>Conversion Rate</CardTitle></CardHeader><CardContent>{stats.conversion_rate}%</CardContent></Card>
      </div>
      <div className="grid grid-cols-2 gap-6">
        <div>
          <h2 className="text-xl font-semibold">Recent Leads</h2>
          <table className="w-full mt-2 border">
            <thead className="bg-gray-100"><tr><th className="p-2">Name</th><th>Email</th><th>Destination</th><th>Status</th></tr></thead>
            <tbody>
              {leads.map(lead => (
                <tr key={lead.id}><td className="p-2">{lead.name}</td><td>{lead.email}</td><td>{lead.destination}</td><td>{lead.status}</td></tr>
              ))}
            </tbody>
          </table>
        </div>
        <div>
          <h2 className="text-xl font-semibold">Your Ads</h2>
          <ul className="list-disc pl-5">{ads.map(ad => (<li key={ad.id}>{ad.type} - {ad.clicks} clicks / {ad.impressions_served} impressions</li>))}</ul>
        </div>
      </div>
    </div>
  );
}
