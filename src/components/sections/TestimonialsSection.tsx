"use client";

import { useEffect, useState } from "react";
import { motion, AnimatePresence } from "framer-motion";
import { ChevronLeft, ChevronRight, Quote } from "lucide-react";
import { FadeIn, SectionHeader } from "@/components/ui/FadeIn";
import { testimonials } from "@/lib/data/content";

export function TestimonialsSection() {
  const [current, setCurrent] = useState(0);

  useEffect(() => {
    const timer = setInterval(() => {
      setCurrent((c) => (c + 1) % testimonials.length);
    }, 6000);
    return () => clearInterval(timer);
  }, []);

  return (
    <section className="section-padding relative overflow-hidden bg-navy">
      <div className="absolute inset-0 bg-[radial-gradient(ellipse_at_top,rgba(212,161,93,0.15),transparent_60%)]" />
      <div className="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <SectionHeader
          label="Client Reviews"
          title="What Our Clients Say"
          light
        />

        <FadeIn className="relative mx-auto max-w-3xl">
          <Quote className="absolute -top-4 -left-2 h-12 w-12 text-teak/30" />
          <div className="min-h-[220px] rounded-2xl glass p-8 md:p-12">
            <AnimatePresence mode="wait">
              <motion.div
                key={current}
                initial={{ opacity: 0, x: 20 }}
                animate={{ opacity: 1, x: 0 }}
                exit={{ opacity: 0, x: -20 }}
                transition={{ duration: 0.5 }}
                className="text-center"
              >
                <div className="mb-4 flex justify-center gap-1">
                  {Array.from({ length: testimonials[current].rating }).map(
                    (_, i) => (
                      <span key={i} className="text-teak">
                        ★
                      </span>
                    )
                  )}
                </div>
                <blockquote className="text-lg leading-relaxed text-white/90 italic md:text-xl">
                  &ldquo;{testimonials[current].content}&rdquo;
                </blockquote>
                <div className="mt-6">
                  <p className="font-semibold text-white">
                    {testimonials[current].name}
                  </p>
                  <p className="text-sm text-teak">
                    {testimonials[current].role} · {testimonials[current].company}
                  </p>
                </div>
              </motion.div>
            </AnimatePresence>
          </div>

          <div className="mt-6 flex items-center justify-center gap-4">
            <button
              type="button"
              onClick={() =>
                setCurrent((c) => (c - 1 + testimonials.length) % testimonials.length)
              }
              className="rounded-full bg-white/10 p-2 text-white transition hover:bg-teak hover:text-navy"
              aria-label="Previous testimonial"
            >
              <ChevronLeft className="h-5 w-5" />
            </button>
            <div className="flex gap-2">
              {testimonials.map((_, i) => (
                <button
                  key={i}
                  type="button"
                  onClick={() => setCurrent(i)}
                  className={`h-2 rounded-full transition-all ${
                    i === current ? "w-8 bg-teak" : "w-2 bg-white/30"
                  }`}
                  aria-label={`Go to testimonial ${i + 1}`}
                />
              ))}
            </div>
            <button
              type="button"
              onClick={() => setCurrent((c) => (c + 1) % testimonials.length)}
              className="rounded-full bg-white/10 p-2 text-white transition hover:bg-teak hover:text-navy"
              aria-label="Next testimonial"
            >
              <ChevronRight className="h-5 w-5" />
            </button>
          </div>
        </FadeIn>
      </div>
    </section>
  );
}

export function CTASection() {
  return (
    <section className="relative overflow-hidden bg-gradient-to-br from-ocean to-navy py-20">
      <div className="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1559827260-dc66d52bef19?w=1920&q=20')] bg-cover bg-center opacity-10" />
      <FadeIn className="relative mx-auto max-w-3xl px-4 text-center sm:px-6">
        <h2 className="font-display text-3xl font-bold text-white md:text-4xl">
          Ready to Build Your Next Vessel?
        </h2>
        <p className="mt-4 text-lg text-white/70">
          Get a detailed quotation for your custom boat project. Our team responds
          within 2 business days.
        </p>
        <div className="mt-8 flex flex-wrap justify-center gap-4">
          <a
            href="/quote"
            className="rounded-full bg-teak px-8 py-4 text-sm font-semibold text-navy transition hover:bg-teak-light hover:shadow-xl"
          >
            Request a Quotation
          </a>
          <a
            href="/contact"
            className="rounded-full border-2 border-white/30 px-8 py-4 text-sm font-semibold text-white transition hover:bg-white/10"
          >
            Contact Us
          </a>
        </div>
      </FadeIn>
    </section>
  );
}
