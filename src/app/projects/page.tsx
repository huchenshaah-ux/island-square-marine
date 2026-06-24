import type { Metadata } from "next";
import Image from "next/image";
import { PageHeader } from "@/components/layout/PageHeader";
import { FadeIn, SectionHeader } from "@/components/ui/FadeIn";
import { projects } from "@/lib/data/content";

export const metadata: Metadata = {
  title: "Projects",
  description: "Explore Island Square Marine's portfolio of custom vessels built for the Indian Ocean.",
};

export default function ProjectsPage() {
  return (
    <>
      <PageHeader
        title="Our Projects"
        subtitle="A showcase of custom vessels we've built for resorts, dive operators, and commercial clients."
        image="https://images.unsplash.com/photo-1569263979104-865ab7d5ad09?w=1920&q=80"
        breadcrumb={[{ label: "Home", href: "/" }, { label: "Projects" }]}
      />
      <section className="section-padding bg-foam">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <SectionHeader
            label="Portfolio"
            title="Featured Fleet"
            description="Safari boats, dive vessels, cargo craft, and luxury yachts."
          />
          <div className="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
            {projects.map((project, i) => (
              <FadeIn key={project.slug} delay={i * 0.06}>
                <article className="group card-hover overflow-hidden rounded-2xl bg-navy shadow-xl">
                  <div className="relative h-60 overflow-hidden">
                    <Image
                      src={project.image}
                      alt={project.title}
                      fill
                      className="object-cover transition duration-700 group-hover:scale-110"
                      sizes="(max-width:768px) 100vw, 33vw"
                    />
                    <span className="absolute top-4 left-4 rounded-full bg-teak px-3 py-1 text-xs font-bold text-navy">
                      {project.category}
                    </span>
                  </div>
                  <div className="p-6">
                    <h3 className="font-display text-xl font-semibold text-white">
                      {project.title}
                    </h3>
                    <p className="mt-2 text-sm text-white/60">{project.description}</p>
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
