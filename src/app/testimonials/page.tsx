import type { Metadata } from "next";
import { PageHeader } from "@/components/layout/PageHeader";
import { FadeIn, SectionHeader } from "@/components/ui/FadeIn";
import { testimonials } from "@/lib/data/content";

export const metadata: Metadata = {
  title: "Testimonials",
  description: "Read what our clients say about Island Square Marine boat building services.",
};

export default function TestimonialsPage() {
  return (
    <>
      <PageHeader
        title="Client Testimonials"
        subtitle="Trusted by resorts, dive operators, and commercial clients across the Maldives."
        image="https://images.unsplash.com/photo-1559827260-dc66d52bef19?w=1920&q=80"
        breadcrumb={[{ label: "Home", href: "/" }, { label: "Testimonials" }]}
      />
      <section className="section-padding bg-foam">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <SectionHeader label="Reviews" title="What Our Clients Say" />
          <div className="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            {testimonials.map((item, i) => (
              <FadeIn key={item.name} delay={i * 0.1}>
                <blockquote className="card-hover flex h-full flex-col rounded-2xl bg-white p-8 shadow-sm ring-1 ring-ocean/5">
                  <div className="mb-4 flex gap-1 text-teak">
                    {Array.from({ length: item.rating }).map((_, j) => (
                      <span key={j}>★</span>
                    ))}
                  </div>
                  <p className="flex-1 text-mist italic">
                    &ldquo;{item.content}&rdquo;
                  </p>
                  <footer className="mt-6 border-t border-ocean/10 pt-4">
                    <p className="font-semibold text-navy">{item.name}</p>
                    <p className="text-sm text-ocean">
                      {item.role} · {item.company}
                    </p>
                  </footer>
                </blockquote>
              </FadeIn>
            ))}
          </div>
        </div>
      </section>
    </>
  );
}
