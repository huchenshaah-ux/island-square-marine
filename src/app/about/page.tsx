import type { Metadata } from "next";
import Image from "next/image";
import { PageHeader } from "@/components/layout/PageHeader";
import { FadeIn } from "@/components/ui/FadeIn";

export const metadata: Metadata = {
  title: "About Us",
  description: "Learn about Island Square Marine — our history, vision, and world-class workshop in the Maldives.",
};

export default function AboutPage() {
  return (
    <>
      <PageHeader
        title="About Island Square Marine"
        subtitle="Building boats for the Maldives since day one — where tradition meets modern marine engineering."
        image="https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?w=1920&q=80"
        breadcrumb={[{ label: "Home", href: "/" }, { label: "About" }]}
      />
      <section className="section-padding">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="grid items-center gap-12 lg:grid-cols-2">
            <FadeIn>
              <div className="relative h-96 overflow-hidden rounded-2xl shadow-2xl">
                <Image
                  src="https://images.unsplash.com/photo-1581092160562-40aa08e78837?w=800&q=80"
                  alt="Boat builders at work"
                  fill
                  className="object-cover"
                  sizes="(max-width:1024px) 100vw, 50vw"
                />
              </div>
            </FadeIn>
            <FadeIn delay={0.15}>
              <span className="text-sm font-semibold tracking-widest text-ocean uppercase">
                Our Story
              </span>
              <h2 className="mt-2 font-display text-3xl font-bold text-navy md:text-4xl">
                Craftsmanship Built for Maldivian Waters
              </h2>
              <p className="mt-4 leading-relaxed text-mist">
                Island Square Marine was founded with a clear mission: deliver world-class
                fiberglass and wooden vessels tailored to the unique demands of the Indian
                Ocean. From a small workshop, we&apos;ve grown into one of the region&apos;s
                most trusted shipyards.
              </p>
              <p className="mt-4 leading-relaxed text-mist">
                Our skilled craftsmen combine traditional boat-building techniques with
                modern marine engineering, ensuring every vessel meets the highest
                standards of safety, durability, and performance.
              </p>
            </FadeIn>
          </div>

          <div className="mt-20 grid gap-6 md:grid-cols-2">
            {[
              {
                title: "Our Vision",
                text: "To be the Indian Ocean's most trusted name in custom vessel construction, setting the standard for quality and innovation.",
              },
              {
                title: "Our Mission",
                text: "Deliver exceptional boats through skilled craftsmanship, premium materials, and unwavering commitment to client satisfaction.",
              },
            ].map((item, i) => (
              <FadeIn key={item.title} delay={i * 0.1}>
                <div className="rounded-2xl bg-foam p-8 ring-1 ring-ocean/10">
                  <h3 className="font-display text-xl font-semibold text-navy">
                    {item.title}
                  </h3>
                  <p className="mt-3 text-mist">{item.text}</p>
                </div>
              </FadeIn>
            ))}
          </div>
        </div>
      </section>
    </>
  );
}
