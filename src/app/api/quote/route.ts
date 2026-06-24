import { NextResponse } from "next/server";

export const runtime = "edge";

export async function POST(request: Request) {
  try {
    const body = await request.json();
    const { name, email, vesselType, details } = body;

    if (!name || !email || !vesselType || !details) {
      return NextResponse.json({ error: "Missing required fields" }, { status: 400 });
    }

    const apiKey = process.env.RESEND_API_KEY;
    if (apiKey) {
      const { Resend } = await import("resend");
      const resend = new Resend(apiKey);
      await resend.emails.send({
        from: process.env.RESEND_FROM_EMAIL || "onboarding@resend.dev",
        to: process.env.RESEND_TO_EMAIL || "info@islandsquaremarine.com",
        subject: `[Quote Request] ${vesselType} — ${name}`,
        text: `Name: ${name}\nEmail: ${email}\nPhone: ${body.phone || "N/A"}\nCompany: ${body.company || "N/A"}\nVessel: ${vesselType}\nLength: ${body.length || "N/A"} ft\n\nDetails:\n${details}`,
      });
    }

    return NextResponse.json({ success: true });
  } catch {
    return NextResponse.json({ error: "Internal server error" }, { status: 500 });
  }
}
