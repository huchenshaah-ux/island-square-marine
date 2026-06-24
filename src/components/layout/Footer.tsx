import Link from "next/link";
import { Anchor, Globe, Mail, MapPin, Phone, Share2 } from "lucide-react";
import { navLinks, siteConfig } from "@/lib/data/content";

export function Footer() {
  return (
    <footer className="bg-navy text-white/80">
      <div className="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div className="grid gap-10 md:grid-cols-2 lg:grid-cols-4">
          <div>
            <div className="mb-4 flex items-center gap-3">
              <div className="flex h-10 w-10 items-center justify-center rounded-full bg-teak/20">
                <Anchor className="h-5 w-5 text-teak" />
              </div>
              <span className="font-display text-xl font-semibold text-white">
                Island Square Marine
              </span>
            </div>
            <p className="text-sm leading-relaxed text-white/60">
              {siteConfig.description}
            </p>
          </div>

          <div>
            <h3 className="mb-4 font-display text-lg text-white">Quick Links</h3>
            <ul className="space-y-2">
              {navLinks.slice(0, 6).map((link) => (
                <li key={link.href}>
                  <Link
                    href={link.href}
                    className="text-sm transition hover:text-teak"
                  >
                    {link.label}
                  </Link>
                </li>
              ))}
            </ul>
          </div>

          <div>
            <h3 className="mb-4 font-display text-lg text-white">Services</h3>
            <ul className="space-y-2 text-sm">
              <li>Fiberglass Construction</li>
              <li>Wooden Boat Building</li>
              <li>Repairs & Refits</li>
              <li>Custom Design</li>
              <li>Maintenance</li>
            </ul>
          </div>

          <div>
            <h3 className="mb-4 font-display text-lg text-white">Contact</h3>
            <ul className="space-y-3 text-sm">
              <li className="flex items-start gap-2">
                <MapPin className="mt-0.5 h-4 w-4 shrink-0 text-teak" />
                {siteConfig.address}
              </li>
              <li className="flex items-center gap-2">
                <Phone className="h-4 w-4 text-teak" />
                <a href={`tel:${siteConfig.phone}`} className="hover:text-teak">
                  {siteConfig.phone}
                </a>
              </li>
              <li className="flex items-center gap-2">
                <Mail className="h-4 w-4 text-teak" />
                <a href={`mailto:${siteConfig.email}`} className="hover:text-teak">
                  {siteConfig.email}
                </a>
              </li>
            </ul>
            <div className="mt-6 flex gap-3">
              {[Globe, Share2, Globe].map((Icon, i) => (
                <a
                  key={i}
                  href="#"
                  className="flex h-10 w-10 items-center justify-center rounded-full bg-white/10 transition hover:bg-teak hover:text-navy"
                  aria-label="Social link"
                >
                  <Icon className="h-4 w-4" />
                </a>
              ))}
            </div>
          </div>
        </div>

        <div className="mt-12 flex flex-col items-center justify-between gap-4 border-t border-white/10 pt-8 text-sm text-white/50 md:flex-row">
          <p>© {new Date().getFullYear()} Island Square Marine. All rights reserved.</p>
          <div className="flex gap-6">
            <Link href="/contact" className="hover:text-teak">
              Contact
            </Link>
            <Link href="/quote" className="hover:text-teak">
              Request Quote
            </Link>
          </div>
        </div>
      </div>
    </footer>
  );
}
