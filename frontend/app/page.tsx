'use client';
import { QueryClient, QueryClientProvider } from '@tanstack/react-query';
import { ChatbotWidget } from '@/components/chat/ChatbotWidget';

const queryClient = new QueryClient();

export default function Home() {
  return (
    <QueryClientProvider client={queryClient}>
      <main className="min-h-screen bg-gray-50 p-8">
        <h1 className="text-3xl font-bold text-green-700 text-center">Nepal Tourism AI</h1>
        <p className="text-center text-gray-600 mt-4">Ask me anything about Nepal tourism!</p>
        <div className="flex justify-center mt-8">
          <ChatbotWidget />
        </div>
      </main>
    </QueryClientProvider>
  );
}
