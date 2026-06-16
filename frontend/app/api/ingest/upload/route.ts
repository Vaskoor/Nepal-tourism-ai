import { NextRequest, NextResponse } from 'next/server';
export async function POST(req: NextRequest) {
  const form = await req.formData();
  const resp = await fetch(`${process.env.LARAVEL_API_URL}/api/ingest/upload`, {
    method: 'POST',
    body: form
  });
  const data = await resp.json();
  return NextResponse.json(data, { status: resp.status });
}
