import CodeExample from "./components/CodeExample";
import FAQ from "./components/FAQ";
import Features from "./components/Features";
import Hero from "./components/Hero";
import Newsletter from "./components/Newsletter";
import QuickStart from "./components/QuickStart";
import Stats from "./components/Stats";
import Testimonials from "./components/Testimonials";
import WhyApnaPHP from "./components/WhyApnaPHP";

export default function Home() {
  return (
    <>
      <Hero />
      <main className="max-w-7xl mx-auto px-6 pb-10 pt-5">
        <Features />
        <CodeExample />
        <QuickStart />
        <WhyApnaPHP />
      </main>
      <Testimonials />
      <Stats />
      <FAQ />
      <Newsletter />
    </>
  );
}
