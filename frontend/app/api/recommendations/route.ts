import { NextRequest, NextResponse } from 'next/server';

export async function GET(req: NextRequest) {
  const url = new URL(req.url);
  const searchParams = url.searchParams;
  const response = await fetch(`${process.env.LARAVEL_API_URL}/api/recommendations?${searchParams}`, {
    headers: { 'Content-Type': 'application/json' },
  });
  const data = await response.json();
  return NextResponse.json(data, { status: response.status });
}
