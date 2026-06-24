"use client";

import Link from "next/link";
import Image from "next/image";
import { ArrowRight } from "lucide-react";
import { FadeIn, SectionHeader } from "@/components/ui/FadeIn";
import { projects, services, whyChooseUs } from "@/lib/data/content";

export function ServicesPreview() {
  return (
    <section className="section-padding bg-white">
      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <SectionHeader
          label="What We Do"
          title="Marine Services"
          description="End-to-end boat building solutions from concept to launch."
        />
        <div className="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
          {services.slice(0, 3).map((service, i) => (
            <FadeIn key={service.title} delay={i * 0.1}>
              <div className="group card-hover overflow-hidden rounded-2xl bg-foam ring-1 ring-ocean/10">
                <div className="relative h-48 overflow-hidden">
                  <Image
                    src={service.image}
                    alt={service.title}
                    fill
                    className="object-cover transition duration-700 group-hover:scale-110"
                    sizes="(max-width:768px) 100vw, 33vw"
                  />
                  <div className="absolute inset-0 bg-gradient-to-t from-navy/80 to-transparent" />
                  <h3 className="absolute bottom-4 left-4 font-display text-xl font-semibold text-white">
                    {service.title}
                  </h3>
                </div>
                <p className="p-6 text-sm leading-relaxed text-mist">
                  {service.description}
                </p>
              </div>
            </FadeIn>
          ))}
        </div>
        <FadeIn className="mt-10 text-center">
          <Link
            href="/services"
            className="inline-flex items-center gap-2 font-semibold text-ocean transition hover:text-teak"
          >
            View All Services <ArrowRight className="h-4 w-4" />
          </Link>
        </FadeIn>
      </div>
    </section>
  );
}

export function WhySection() {
  return (
    <section className="section-padding bg-foam">
      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <SectionHeader
          label="Excellence at Sea"
          title="Why Choose Island Square"
        />
        <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
          {whyChooseUs.map((item, i) => (
            <FadeIn key={item.title} delay={i * 0.08}>
              <div className="card-hover rounded-2xl bg-white p-8 text-center shadow-sm ring-1 ring-ocean/5">
                <div className="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-ocean/10 text-xl font-bold text-ocean">
                  {String(i + 1).padStart(2, "0")}
                </div>
                <h3 className="font-display text-lg font-semibold text-navy">
                  {item.title}
                </h3>
                <p className="mt-2 text-sm text-mist">{item.description}</p>
              </div>
            </FadeIn>
          ))}
        </div>
      </div>
    </section>
  );
}

export function ProjectsPreview() {
  return (
    <section className="section-padding bg-white">
      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <SectionHeader
          label="Our Portfolio"
          title="Featured Projects"
          description="Explore our latest vessel builds across the Indian Ocean."
        />
        <div className="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
          {projects.slice(0, 3).map((project, i) => (
            <FadeIn key={project.slug} delay={i * 0.1}>
              <Link
                href="/projects"
                className="group card-hover block overflow-hidden rounded-2xl bg-navy shadow-xl"
              >
                <div className="relative h-56 overflow-hidden">
                  <Image
                    src={project.image}
                    alt={project.title}
                    fill
                    className="object-cover transition duration-700 group-hover:scale-110"
                    sizes="(max-width:768px) 100vw, 33vw"
                  />
                  <span className="absolute top-4 left-4 rounded-full bg-teak px-3 py-1 text-xs font-semibold text-navy">
                    {project.category}
                  </span>
                </div>
                <div className="p-6">
                  <h3 className="font-display text-xl font-semibold text-white">
                    {project.title}
                  </h3>
                  <p className="mt-2 text-sm text-white/60 line-clamp-2">
                    {project.description}
                  </p>
                </div>
              </Link>
            </FadeIn>
          ))}
        </div>
        <FadeIn className="mt-10 text-center">
          <Link
            href="/projects"
            className="inline-flex items-center gap-2 rounded-full bg-ocean px-8 py-3 text-sm font-semibold text-white transition hover:bg-ocean-light"
          >
            View All Projects <ArrowRight className="h-4 w-4" />
          </Link>
        </FadeIn>
      </div>
    </section>
  );
}
