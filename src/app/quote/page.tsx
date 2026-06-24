"use client";

import { useState } from "react";
import { PageHeader } from "@/components/layout/PageHeader";
import { FadeIn } from "@/components/ui/FadeIn";
import { Send } from "lucide-react";

const vesselTypes = [
  "Safari Boat",
  "Dive Boat",
  "Cargo Vessel",
  "Luxury Yacht",
  "Fishing Vessel",
  "Passenger Ferry",
  "Other",
];

export default function QuotePage() {
  const [status, setStatus] = useState<"idle" | "loading" | "success" | "error">("idle");

  async function handleSubmit(e: React.FormEvent<HTMLFormElement>) {
    e.preventDefault();
    setStatus("loading");
    const form = e.currentTarget;
    const data = Object.fromEntries(new FormData(form));

    try {
      const res = await fetch("/api/quote", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(data),
      });
      if (!res.ok) throw new Error("Failed");
      setStatus("success");
      form.reset();
    } catch {
      setStatus("error");
    }
  }

  return (
    <>
      <PageHeader
        title="Request a Quotation"
        subtitle="Tell us about your vessel requirements and we'll provide a detailed quote within 2 business days."
        image="https://images.unsplash.com/photo-1569263979104-865ab7d5ad09?w=1920&q=80"
        breadcrumb={[{ label: "Home", href: "/" }, { label: "Quote" }]}
      />
      <section className="section-padding bg-foam">
        <div className="mx-auto max-w-2xl px-4 sm:px-6 lg:px-8">
          <FadeIn>
            <form
              onSubmit={handleSubmit}
              className="rounded-2xl bg-white p-8 shadow-lg ring-1 ring-ocean/10 md:p-10"
            >
              <div className="grid gap-4 sm:grid-cols-2">
                <div>
                  <label className="mb-1 block text-sm font-medium text-navy">Full Name</label>
                  <input
                    name="name"
                    required
                    className="w-full rounded-lg border border-ocean/20 px-4 py-3 text-sm outline-none focus:border-ocean focus:ring-2 focus:ring-ocean/20"
                  />
                </div>
                <div>
                  <label className="mb-1 block text-sm font-medium text-navy">Email</label>
                  <input
                    name="email"
                    type="email"
                    required
                    className="w-full rounded-lg border border-ocean/20 px-4 py-3 text-sm outline-none focus:border-ocean focus:ring-2 focus:ring-ocean/20"
                  />
                </div>
                <div>
                  <label className="mb-1 block text-sm font-medium text-navy">Phone</label>
                  <input
                    name="phone"
                    type="tel"
                    className="w-full rounded-lg border border-ocean/20 px-4 py-3 text-sm outline-none focus:border-ocean focus:ring-2 focus:ring-ocean/20"
                  />
                </div>
                <div>
                  <label className="mb-1 block text-sm font-medium text-navy">Company</label>
                  <input
                    name="company"
                    className="w-full rounded-lg border border-ocean/20 px-4 py-3 text-sm outline-none focus:border-ocean focus:ring-2 focus:ring-ocean/20"
                  />
                </div>
              </div>

              <div className="mt-4 grid gap-4 sm:grid-cols-2">
                <div>
                  <label className="mb-1 block text-sm font-medium text-navy">Vessel Type</label>
                  <select
                    name="vesselType"
                    required
                    className="w-full rounded-lg border border-ocean/20 px-4 py-3 text-sm outline-none focus:border-ocean focus:ring-2 focus:ring-ocean/20"
                  >
                    <option value="">Select type</option>
                    {vesselTypes.map((t) => (
                      <option key={t} value={t}>
                        {t}
                      </option>
                    ))}
                  </select>
                </div>
                <div>
                  <label className="mb-1 block text-sm font-medium text-navy">
                    Length (feet)
                  </label>
                  <input
                    name="length"
                    type="number"
                    min="10"
                    className="w-full rounded-lg border border-ocean/20 px-4 py-3 text-sm outline-none focus:border-ocean focus:ring-2 focus:ring-ocean/20"
                  />
                </div>
              </div>

              <div className="mt-4">
                <label className="mb-1 block text-sm font-medium text-navy">
                  Project Details
                </label>
                <textarea
                  name="details"
                  required
                  rows={5}
                  placeholder="Describe your vessel requirements, intended use, timeline, etc."
                  className="w-full rounded-lg border border-ocean/20 px-4 py-3 text-sm outline-none focus:border-ocean focus:ring-2 focus:ring-ocean/20"
                />
              </div>

              <button
                type="submit"
                disabled={status === "loading"}
                className="mt-6 inline-flex w-full items-center justify-center gap-2 rounded-full bg-teak py-4 text-sm font-semibold text-navy transition hover:bg-teak-light disabled:opacity-60"
              >
                <Send className="h-4 w-4" />
                {status === "loading" ? "Submitting..." : "Submit Quotation Request"}
              </button>

              {status === "success" && (
                <p className="mt-4 text-center text-sm text-green-600">
                  Quotation request submitted! We&apos;ll be in touch within 2 business days.
                </p>
              )}
              {status === "error" && (
                <p className="mt-4 text-center text-sm text-red-600">
                  Something went wrong. Please try again.
                </p>
              )}
            </form>
          </FadeIn>
        </div>
      </section>
    </>
  );
}
