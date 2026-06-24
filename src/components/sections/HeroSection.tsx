"use client";

import Link from "next/link";
import Image from "next/image";
import { motion } from "framer-motion";
import { ArrowRight, ChevronDown } from "lucide-react";

export function HeroSection() {
  return (
    <section className="relative flex min-h-screen items-center overflow-hidden">
      <Image
        src="https://images.unsplash.com/photo-1567899378494-47b22a2ae96a?w=1920&q=80"
        alt="Luxury boat on ocean"
        fill
        priority
        className="object-cover"
        sizes="100vw"
      />
      <div className="hero-gradient absolute inset-0" />

      {/* Animated wave overlay */}
      <div className="pointer-events-none absolute inset-x-0 bottom-0 h-32 bg-gradient-to-t from-navy to-transparent" />

      <div className="relative z-10 mx-auto max-w-7xl px-4 pt-32 pb-20 sm:px-6 lg:px-8">
        <div className="max-w-3xl">
          <motion.span
            initial={{ opacity: 0, y: 20 }}
            animate={{ opacity: 1, y: 0 }}
            transition={{ duration: 0.6 }}
            className="mb-4 inline-block rounded-full border border-teak/40 bg-teak/10 px-4 py-1.5 text-sm font-medium tracking-wide text-teak uppercase backdrop-blur-sm"
          >
            Maldives Premier Shipyard
          </motion.span>

          <motion.h1
            initial={{ opacity: 0, y: 30 }}
            animate={{ opacity: 1, y: 0 }}
            transition={{ duration: 0.8, delay: 0.1 }}
            className="font-display text-4xl leading-tight font-bold text-white sm:text-5xl lg:text-6xl xl:text-7xl"
          >
            Crafting{" "}
            <span className="text-gradient">World-Class</span> Vessels for the
            Indian Ocean
          </motion.h1>

          <motion.p
            initial={{ opacity: 0, y: 30 }}
            animate={{ opacity: 1, y: 0 }}
            transition={{ duration: 0.8, delay: 0.25 }}
            className="mt-6 max-w-xl text-lg leading-relaxed text-white/80"
          >
            Custom safari boats, dive vessels, cargo craft, and luxury yachts —
            built with precision craftsmanship for Maldivian waters.
          </motion.p>

          <motion.div
            initial={{ opacity: 0, y: 30 }}
            animate={{ opacity: 1, y: 0 }}
            transition={{ duration: 0.8, delay: 0.4 }}
            className="mt-10 flex flex-wrap gap-4"
          >
            <Link
              href="/quote"
              className="group inline-flex items-center gap-2 rounded-full bg-teak px-8 py-4 text-sm font-semibold text-navy transition hover:bg-teak-light hover:shadow-xl hover:shadow-teak/30"
            >
              Request a Quotation
              <ArrowRight className="h-4 w-4 transition group-hover:translate-x-1" />
            </Link>
            <Link
              href="/projects"
              className="inline-flex items-center gap-2 rounded-full border-2 border-white/30 px-8 py-4 text-sm font-semibold text-white backdrop-blur-sm transition hover:border-white hover:bg-white/10"
            >
              View Our Fleet
            </Link>
          </motion.div>
        </div>
      </div>

      <motion.div
        initial={{ opacity: 0 }}
        animate={{ opacity: 1 }}
        transition={{ delay: 1.2 }}
        className="absolute bottom-8 left-1/2 -translate-x-1/2"
      >
        <ChevronDown className="h-6 w-6 animate-bounce text-white/50" />
      </motion.div>
    </section>
  );
}
