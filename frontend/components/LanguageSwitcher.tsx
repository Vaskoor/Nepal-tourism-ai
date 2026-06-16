'use client';
import { useRouter } from 'next/navigation';
import { useState } from 'react';

const languages = [
  { code: 'en', name: 'English', flag: '🇬🇧' },
  { code: 'ne', name: 'नेपाली', flag: '🇳🇵' },
  { code: 'hi', name: 'हिन्दी', flag: '🇮🇳' },
  { code: 'zh', name: '中文', flag: '🇨🇳' },
  { code: 'de', name: 'Deutsch', flag: '🇩🇪' },
  { code: 'fr', name: 'Français', flag: '🇫🇷' },
  { code: 'ja', name: '日本語', flag: '🇯🇵' },
  { code: 'es', name: 'Español', flag: '🇪🇸' },
  { code: 'ru', name: 'Русский', flag: '🇷🇺' },
  { code: 'ar', name: 'العربية', flag: '🇸🇦' },
];

export function LanguageSwitcher() {
  const router = useRouter();
  const [current, setCurrent] = useState('en');
  const switchLanguage = async (code: string) => {
    await fetch('/api/language/switch', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ locale: code }),
    });
    setCurrent(code);
    router.refresh();
  };
  return (
    <div className="relative inline-block">
      <select onChange={(e) => switchLanguage(e.target.value)} value={current}>
        {languages.map(lang => (
          <option key={lang.code} value={lang.code}>{lang.flag} {lang.name}</option>
        ))}
      </select>
    </div>
  );
}
