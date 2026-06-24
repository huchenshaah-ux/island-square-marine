import type { Metadata } from "next";
import Image from "next/image";
import { PageHeader } from "@/components/layout/PageHeader";
import { FadeIn, SectionHeader } from "@/components/ui/FadeIn";
import { services } from "@/lib/data/content";

export const metadata: Metadata = {
  title: "Services",
  description: "Fiberglass construction, wooden boat building, repairs, custom design, and marine engineering.",
};

export default function ServicesPage() {
  return (
    <>
      <PageHeader
        title="Our Services"
        subtitle="Complete marine solutions from design and construction to maintenance and refits."
        image="https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=1920&q=80"
        breadcrumb={[{ label: "Home", href: "/" }, { label: "Services" }]}
      />
      <section className="section-padding">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <SectionHeader
            label="What We Offer"
            title="Marine Services"
            description="Every service backed by decades of shipyard expertise."
          />
          <div className="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
            {services.map((service, i) => (
              <FadeIn key={service.title} delay={i * 0.08}>
                <article className="group card-hover overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-ocean/5">
                  <div className="relative h-52 overflow-hidden">
                    <Image
                      src={service.image}
                      alt={service.title}
                      fill
                      className="object-cover transition duration-700 group-hover:scale-110"
                      sizes="(max-width:768px) 100vw, 33vw"
                    />
                  </div>
                  <div className="p-6">
                    <h3 className="font-display text-xl font-semibold text-navy">
                      {service.title}
                    </h3>
                    <p className="mt-3 text-sm leading-relaxed text-mist">
                      {service.description}
                    </p>
                  </div>
                </article>
              </FadeIn>
            ))}
          </div>
        </div>
      </section>
    </>
  );
}
