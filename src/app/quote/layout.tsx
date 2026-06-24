import type { Metadata } from "next";

export const metadata: Metadata = {
  title: "Request a Quotation",
  description: "Request a custom boat building quotation from Island Square Marine.",
};

export default function QuoteLayout({
  children,
}: {
  children: React.ReactNode;
}) {
  return children;
}
