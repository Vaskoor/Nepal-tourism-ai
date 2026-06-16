'use client';
import { useState, useRef } from 'react';
import { useMutation } from '@tanstack/react-query';

export function VoiceInput({ onTranscription }) {
  const [recording, setRecording] = useState(false);
  const mediaRecorder = useRef(null);
  const chunks = useRef([]);

  const mutation = useMutation({
    mutationFn: async (blob) => {
      const form = new FormData();
      form.append('audio', blob, 'recording.webm');
      const res = await fetch('/api/voice/transcribe', { method: 'POST', body: form });
      return res.json();
    },
    onSuccess: (data) => onTranscription(data.text)
  });

  const startRecording = async () => {
    const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
    mediaRecorder.current = new MediaRecorder(stream);
    chunks.current = [];
    mediaRecorder.current.ondataavailable = (e) => chunks.current.push(e.data);
    mediaRecorder.current.onstop = () => {
      const blob = new Blob(chunks.current, { type: 'audio/webm' });
      mutation.mutate(blob);
    };
    mediaRecorder.current.start();
    setRecording(true);
  };

  const stopRecording = () => {
    mediaRecorder.current.stop();
    setRecording(false);
  };

  return (
    <button
      onMouseDown={startRecording}
      onMouseUp={stopRecording}
      className="bg-gray-200 p-2 rounded-full"
    >
      🎤 {recording ? 'Recording...' : 'Hold to speak'}
    </button>
  );
}
