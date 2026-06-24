"use client";

import { useState } from "react";
import { PageHeader } from "@/components/layout/PageHeader";
import { FadeIn } from "@/components/ui/FadeIn";
import { siteConfig } from "@/lib/data/content";
import { Mail, MapPin, Phone, Send } from "lucide-react";

export default function ContactPage() {
  const [status, setStatus] = useState<"idle" | "loading" | "success" | "error">("idle");

  async function handleSubmit(e: React.FormEvent<HTMLFormElement>) {
    e.preventDefault();
    setStatus("loading");
    const form = e.currentTarget;
    const data = Object.fromEntries(new FormData(form));

    try {
      const res = await fetch("/api/contact", {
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
        title="Contact Us"
        subtitle="Get in touch with our team for inquiries, site visits, or project consultations."
        image="https://images.unsplash.com/photo-1567899378494-47b22a2ae96a?w=1920&q=80"
        breadcrumb={[{ label: "Home", href: "/" }, { label: "Contact" }]}
      />
      <section className="section-padding">
        <div className="mx-auto grid max-w-7xl gap-12 px-4 lg:grid-cols-2 lg:px-8">
          <FadeIn>
            <h2 className="font-display text-2xl font-bold text-navy">
              Get in Touch
            </h2>
            <p className="mt-3 text-mist">
              We&apos;d love to hear about your project. Reach out and our team will
              respond within 2 business days.
            </p>
            <ul className="mt-8 space-y-4">
              {[
                { icon: MapPin, text: siteConfig.address },
                { icon: Phone, text: siteConfig.phone, href: `tel:${siteConfig.phone}` },
                { icon: Mail, text: siteConfig.email, href: `mailto:${siteConfig.email}` },
              ].map(({ icon: Icon, text, href }) => (
                <li key={text} className="flex items-center gap-3 text-mist">
                  <div className="flex h-10 w-10 items-center justify-center rounded-full bg-ocean/10">
                    <Icon className="h-4 w-4 text-ocean" />
                  </div>
                  {href ? (
                    <a href={href} className="hover:text-ocean">
                      {text}
                    </a>
                  ) : (
                    text
                  )}
                </li>
              ))}
            </ul>
          </FadeIn>

          <FadeIn delay={0.15}>
            <form
              onSubmit={handleSubmit}
              className="rounded-2xl bg-white p-8 shadow-lg ring-1 ring-ocean/10"
            >
              <div className="grid gap-4 sm:grid-cols-2">
                <div>
                  <label className="mb-1 block text-sm font-medium text-navy">Name</label>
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
              </div>
              <div className="mt-4">
                <label className="mb-1 block text-sm font-medium text-navy">Subject</label>
                <input
                  name="subject"
                  required
                  className="w-full rounded-lg border border-ocean/20 px-4 py-3 text-sm outline-none focus:border-ocean focus:ring-2 focus:ring-ocean/20"
                />
              </div>
              <div className="mt-4">
                <label className="mb-1 block text-sm font-medium text-navy">Message</label>
                <textarea
                  name="message"
                  required
                  rows={5}
                  className="w-full rounded-lg border border-ocean/20 px-4 py-3 text-sm outline-none focus:border-ocean focus:ring-2 focus:ring-ocean/20"
                />
              </div>
              <button
                type="submit"
                disabled={status === "loading"}
                className="mt-6 inline-flex w-full items-center justify-center gap-2 rounded-full bg-ocean py-3.5 text-sm font-semibold text-white transition hover:bg-ocean-light disabled:opacity-60"
              >
                <Send className="h-4 w-4" />
                {status === "loading" ? "Sending..." : "Send Message"}
              </button>
              {status === "success" && (
                <p className="mt-3 text-center text-sm text-green-600">
                  Message sent successfully!
                </p>
              )}
              {status === "error" && (
                <p className="mt-3 text-center text-sm text-red-600">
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
