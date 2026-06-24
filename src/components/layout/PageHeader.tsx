import Link from "next/link";
import Image from "next/image";
import { FadeIn } from "@/components/ui/FadeIn";

export function PageHeader({
  title,
  subtitle,
  image = "https://images.unsplash.com/photo-1567899378494-47b22a2ae96a?w=1920&q=80",
  breadcrumb,
}: {
  title: string;
  subtitle?: string;
  image?: string;
  breadcrumb?: { label: string; href?: string }[];
}) {
  return (
    <section className="relative flex min-h-[45vh] items-center overflow-hidden pt-24">
      <Image src={image} alt="" fill className="object-cover" priority sizes="100vw" />
      <div className="hero-gradient absolute inset-0" />
      <div className="relative z-10 mx-auto w-full max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        {breadcrumb && (
          <nav className="mb-4 flex items-center gap-2 text-sm text-white/60">
            {breadcrumb.map((item, i) => (
              <span key={item.label} className="flex items-center gap-2">
                {i > 0 && <span>/</span>}
                {item.href ? (
                  <Link href={item.href} className="hover:text-teak">
                    {item.label}
                  </Link>
                ) : (
                  <span className="text-teak">{item.label}</span>
                )}
              </span>
            ))}
          </nav>
        )}
        <FadeIn>
          <h1 className="font-display text-4xl font-bold text-white md:text-5xl lg:text-6xl">
            {title}
          </h1>
          {subtitle && (
            <p className="mt-4 max-w-2xl text-lg text-white/75">{subtitle}</p>
          )}
        </FadeIn>
      </div>
    </section>
  );
}
