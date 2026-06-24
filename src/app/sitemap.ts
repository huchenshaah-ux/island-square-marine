import type { MetadataRoute } from "next";
import { siteConfig } from "@/lib/data/content";

export default function sitemap(): MetadataRoute.Sitemap {
  const base = process.env.NEXT_PUBLIC_SITE_URL || "https://islandsquaremarine.com";
  const routes = [
    "",
    "/about",
    "/services",
    "/projects",
    "/journey",
    "/news",
    "/testimonials",
    "/contact",
    "/quote",
  ];

  return routes.map((route) => ({
    url: `${base}${route}`,
    lastModified: new Date(),
    changeFrequency: route === "" ? "weekly" : "monthly",
    priority: route === "" ? 1 : 0.8,
  }));
}
