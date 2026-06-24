import type { Metadata } from "next";
import Image from "next/image";
import { PageHeader } from "@/components/layout/PageHeader";
import { FadeIn, SectionHeader } from "@/components/ui/FadeIn";
import { news } from "@/lib/data/content";

export const metadata: Metadata = {
  title: "News & Updates",
  description: "Latest news, project launches, and company updates from Island Square Marine.",
};

export default function NewsPage() {
  return (
    <>
      <PageHeader
        title="News & Updates"
        subtitle="Stay informed about our latest projects, expansions, and industry news."
        image="https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?w=1920&q=80"
        breadcrumb={[{ label: "Home", href: "/" }, { label: "News" }]}
      />
      <section className="section-padding">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <SectionHeader label="Latest" title="Company News" />
          <div className="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
            {news.map((item, i) => (
              <FadeIn key={item.slug} delay={i * 0.1}>
                <article className="group card-hover overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-ocean/5">
                  <div className="relative h-48 overflow-hidden">
                    <Image
                      src={item.image}
                      alt={item.title}
                      fill
                      className="object-cover transition duration-700 group-hover:scale-110"
                      sizes="(max-width:768px) 100vw, 33vw"
                    />
                    <span className="absolute top-4 left-4 rounded-full bg-ocean px-3 py-1 text-xs font-semibold text-white">
                      {item.category}
                    </span>
                  </div>
                  <div className="p-6">
                    <time className="text-xs text-mist">
                      {new Date(item.date).toLocaleDateString("en-US", {
                        year: "numeric",
                        month: "long",
                        day: "numeric",
                      })}
                    </time>
                    <h3 className="mt-2 font-display text-lg font-semibold text-navy">
                      {item.title}
                    </h3>
                    <p className="mt-2 text-sm text-mist">{item.excerpt}</p>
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
