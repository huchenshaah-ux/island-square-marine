import type { Metadata } from "next";
import { PageHeader } from "@/components/layout/PageHeader";
import { FadeIn, SectionHeader } from "@/components/ui/FadeIn";
import { journeyPhases } from "@/lib/data/content";

export const metadata: Metadata = {
  title: "Our Journey",
  description: "From design to delivery — the Island Square Marine boat building process.",
};

export default function JourneyPage() {
  return (
    <>
      <PageHeader
        title="Our Journey"
        subtitle="Four phases of precision craftsmanship from concept to launch."
        image="https://images.unsplash.com/photo-1581092160562-40aa08e78837?w=1920&q=80"
        breadcrumb={[{ label: "Home", href: "/" }, { label: "Our Journey" }]}
      />
      <section className="section-padding">
        <div className="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
          <SectionHeader
            label="Build Process"
            title="From Blueprint to Sea Trial"
          />
          <div className="relative">
            <div className="absolute top-0 left-8 h-full w-0.5 bg-gradient-to-b from-ocean via-teak to-ocean md:left-1/2 md:-translate-x-px" />
            {journeyPhases.map((phase, i) => (
              <FadeIn key={phase.phase} delay={i * 0.12}>
                <div
                  className={`relative mb-12 flex gap-8 md:mb-16 ${
                    i % 2 === 0 ? "md:flex-row" : "md:flex-row-reverse"
                  }`}
                >
                  <div className="hidden w-1/2 md:block" />
                  <div
                    className={`w-full md:w-1/2 ${
                      i % 2 === 0 ? "md:pr-12 md:text-right" : "md:pl-12"
                    }`}
                  >
                    <div className="rounded-2xl bg-white p-8 shadow-lg ring-1 ring-ocean/10">
                      <span className="font-display text-3xl font-bold text-teak">
                        {phase.phase}
                      </span>
                      <h3 className="mt-2 font-display text-xl font-semibold text-navy">
                        {phase.title}
                      </h3>
                      <p className="mt-3 text-mist">{phase.description}</p>
                    </div>
                  </div>
                  <div className="absolute left-8 flex h-4 w-4 -translate-x-1/2 items-center justify-center rounded-full bg-teak ring-4 ring-white md:left-1/2">
                    <span className="sr-only">Phase {phase.phase}</span>
                  </div>
                </div>
              </FadeIn>
            ))}
          </div>
        </div>
      </section>
    </>
  );
}
