'use client';
import { useState } from 'react';
import { useMutation } from '@tanstack/react-query';

export function DocumentUploader() {
  const [file, setFile] = useState<File | null>(null);
  const mutation = useMutation({
    mutationFn: async () => {
      if (!file) throw new Error('No file');
      const form = new FormData();
      form.append('file', file);
      const res = await fetch('/api/ingest/upload', { method: 'POST', body: form });
      return res.json();
    },
    onSuccess: (data) => alert(`Uploaded: ${data.message}`)
  });
  return (
    <div className="p-4 border rounded">
      <input type="file" onChange={e => setFile(e.target.files?.[0] || null)} accept=".pdf,.docx,.csv,.xlsx,.txt,.jpg,.png" />
      <button onClick={() => mutation.mutate()} disabled={!file || mutation.isPending} className="bg-blue-600 text-white px-4 py-2 rounded mt-2">
        {mutation.isPending ? 'Uploading...' : 'Upload & Index'}
      </button>
    </div>
  );
}
