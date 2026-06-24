"use client";

import { motion } from "framer-motion";
import { ReactNode } from "react";

type FadeInProps = {
  children: ReactNode;
  className?: string;
  delay?: number;
  direction?: "up" | "down" | "left" | "right";
};

export function FadeIn({
  children,
  className,
  delay = 0,
  direction = "up",
}: FadeInProps) {
  const offsets = {
    up: { y: 40, x: 0 },
    down: { y: -40, x: 0 },
    left: { x: 40, y: 0 },
    right: { x: -40, y: 0 },
  };

  return (
    <motion.div
      className={className}
      initial={{ opacity: 0, ...offsets[direction] }}
      whileInView={{ opacity: 1, x: 0, y: 0 }}
      viewport={{ once: true, margin: "-80px" }}
      transition={{ duration: 0.7, delay, ease: [0.22, 1, 0.36, 1] }}
    >
      {children}
    </motion.div>
  );
}

export function SectionHeader({
  label,
  title,
  description,
  light = false,
}: {
  label: string;
  title: string;
  description?: string;
  light?: boolean;
}) {
  return (
    <FadeIn className="mx-auto mb-14 max-w-2xl text-center">
      <span
        className={`mb-3 inline-block text-sm font-semibold tracking-widest uppercase ${
          light ? "text-teak" : "text-ocean"
        }`}
      >
        {label}
      </span>
      <h2
        className={`font-display text-3xl font-bold md:text-4xl lg:text-5xl ${
          light ? "text-white" : "text-navy"
        }`}
      >
        {title}
      </h2>
      {description && (
        <p
          className={`mt-4 text-lg ${
            light ? "text-white/70" : "text-mist"
          }`}
        >
          {description}
        </p>
      )}
      <div
        className={`mx-auto mt-6 h-1 w-16 rounded-full ${
          light ? "bg-teak" : "bg-gradient-to-r from-ocean to-teak"
        }`}
      />
    </FadeIn>
  );
}
