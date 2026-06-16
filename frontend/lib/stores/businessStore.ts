import { create } from 'zustand';

interface BusinessStore {
  stats: any;
  leads: any[];
  ads: any[];
  fetchDashboard: () => Promise<void>;
}

export const useBusinessStore = create<BusinessStore>((set) => ({
  stats: {},
  leads: [],
  ads: [],
  fetchDashboard: async () => {
    const res = await fetch('/api/business/dashboard');
    const data = await res.json();
    set({ stats: data.stats, leads: data.recent_leads, ads: data.ads });
  },
}));
