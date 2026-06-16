'use client';
import { useState } from 'react';
import { useMutation } from '@tanstack/react-query';

export function ChatbotWidget() {
  const [messages, setMessages] = useState([]);
  const [input, setInput] = useState('');
  const mutation = useMutation({
    mutationFn: async (userMessage) => {
      const res = await fetch('/api/chat', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ message: userMessage }),
      });
      return res.json();
    },
    onSuccess: (data) => {
      setMessages(prev => [...prev, { role: 'assistant', content: data.answer }]);
    },
  });
  const handleSend = () => {
    if (!input.trim()) return;
    setMessages(prev => [...prev, { role: 'user', content: input }]);
    mutation.mutate(input);
    setInput('');
  };
  return (
    <div className="w-96 bg-white rounded-lg shadow-lg p-4">
      <div className="h-80 overflow-y-auto mb-4 space-y-2">
        {messages.map((msg, i) => (
          <div key={i} className={`p-2 rounded ${msg.role === 'user' ? 'bg-blue-100' : 'bg-gray-100'}`}>
            <strong>{msg.role === 'user' ? 'You' : 'AI'}:</strong> {msg.content}
          </div>
        ))}
        {mutation.isPending && <div className="text-gray-400">Thinking...</div>}
      </div>
      <div className="flex gap-2">
        <input
          type="text"
          value={input}
          onChange={(e) => setInput(e.target.value)}
          onKeyPress={(e) => e.key === 'Enter' && handleSend()}
          className="flex-1 border rounded px-3 py-2"
          placeholder="Ask about Nepal..."
        />
        <button onClick={handleSend} className="bg-green-600 text-white px-4 py-2 rounded">
          Send
        </button>
      </div>
    </div>
  );
}
