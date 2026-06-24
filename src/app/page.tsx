import { HeroSection } from "@/components/sections/HeroSection";
import {
  ProjectsPreview,
  ServicesPreview,
  WhySection,
} from "@/components/sections/HomeSections";
import { StatsSection } from "@/components/sections/StatsSection";
import {
  CTASection,
  TestimonialsSection,
} from "@/components/sections/TestimonialsSection";

export default function HomePage() {
  return (
    <>
      <HeroSection />
      <StatsSection />
      <ServicesPreview />
      <WhySection />
      <ProjectsPreview />
      <TestimonialsSection />
      <CTASection />
    </>
  );
}
