'use client';
import { useEffect, useState } from 'react';

export function SocialProof({ assetId, bookings, todayBookings, rating, reviewCount }) {
  const [show, setShow] = useState(true);
  useEffect(() => {
    const timer = setTimeout(() => setShow(false), 5000);
    return () => clearTimeout(timer);
  }, []);
  if (!show) return null;
  return (
    <div className="fixed bottom-20 right-4 bg-green-100 border-l-4 border-green-500 p-3 rounded shadow-lg text-sm z-50">
      {todayBookings > 0 && <div>🔥 {todayBookings} people booked this today!</div>}
      {bookings > 50 && <div>⭐ {bookings}+ travelers booked this</div>}
      {rating > 4.5 && <div>🌟 {rating}/5 from {reviewCount} reviews</div>}
    </div>
  );
}
