import { useState, useEffect, useRef, useCallback } from "react";
import useEmblaCarousel from "embla-carousel-react";
import { createFileRoute } from "@tanstack/react-router";
import { ArrowUpRight, Camera, Mic, Sparkles, Instagram, Mail, Youtube, ChevronLeft, ChevronRight, Play } from "lucide-react";

import heroBg from "@/assets/hero-bg.jpg";
import { VideoCard, type VideoItem } from "@/components/site/VideoCard";
import { ReelsModal } from "@/components/site/ReelsModal";
import { Marquee } from "@/components/site/Marquee";

export const Route = createFileRoute("/")({
  head: () => ({
    meta: [
      { title: "Ohjay Media — Videographer & Presenter" },
      {
        name: "description",
        content:
          "Ohjay Media is a videographer and presenter crafting cinematic brand films, events and on-screen hosting.",
      },
      { property: "og:title", content: "Ohjay Media — Videographer & Presenter" },
      {
        property: "og:description",
        content: "Cinematic brand films, event coverage and on-screen hosting by Ohjay Media.",
      },
    ],
  }),
  component: Index,
});

const work: VideoItem[] = [
  {
    title: "Neon Nights Campaign",
    category: "Brand Film",
    year: "2026",
    src: "https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerBlazes.mp4",
    poster: "https://images.unsplash.com/photo-1509198397868-475647b2a1e5?auto=format&fit=crop&w=600&q=80"
  },
  {
    title: "Lagos Fashion Week",
    category: "Event Coverage",
    year: "2025",
    src: "https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerEscapes.mp4",
    poster: "https://images.unsplash.com/photo-1492691527719-9d1e07e534b4?auto=format&fit=crop&w=600&q=80"
  },
  {
    title: "The Ohjay Show — Ep. 12",
    category: "Presenting",
    year: "2025",
    src: "https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4",
    poster: "https://images.unsplash.com/photo-1507679799987-c73779587ccf?auto=format&fit=crop&w=600&q=80"
  },
  {
    title: "Bloom Skincare",
    category: "Product Commercial",
    year: "2025",
    src: "https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerFun.mp4",
    poster: "https://images.unsplash.com/photo-1512290923902-8a9f81dc236c?auto=format&fit=crop&w=600&q=80"
  },
  {
    title: "Sound Sessions Live",
    category: "Music Video",
    year: "2024",
    src: "https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerJoyrides.mp4",
    poster: "https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=600&q=80"
  },
  {
    title: "Founders Series",
    category: "Documentary",
    year: "2024",
    src: "https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/SubaruOutbackOnStreetAndDirt.mp4",
    poster: "https://images.unsplash.com/photo-1498038432885-c6f3f1b912ee?auto=format&fit=crop&w=600&q=80"
  },
];

const services = [
  {
    icon: Camera,
    title: "Videography",
    copy: "Concept to final cut — brand films, commercials, events and music videos shot with cinematic intent.",
  },
  {
    icon: Mic,
    title: "Presenting & Hosting",
    copy: "On-camera hosting for shows, red carpets, panels and branded content with warmth and control.",
  },
  {
    icon: Sparkles,
    title: "Creative Direction",
    copy: "Moodboards, shot lists, styling and story architecture that make a brand unmistakably itself.",
  },
];

function Index() {
  const [isScrolled, setIsScrolled] = useState(false);
  const [activeReelIndex, setActiveReelIndex] = useState<number | null>(null);
  const [emblaRef, emblaApi] = useEmblaCarousel({
    align: "start",
    loop: false,
    dragFree: true,
  });

  const scroll = useCallback(
    (direction: "left" | "right") => {
      if (!emblaApi) return;
      if (direction === "left") {
        emblaApi.scrollPrev();
      } else {
        emblaApi.scrollNext();
      }
    },
    [emblaApi],
  );

  useEffect(() => {
    const handleScroll = () => {
      if (window.scrollY > 20) {
        setIsScrolled(true);
      } else {
        setIsScrolled(false);
      }
    };
    window.addEventListener("scroll", handleScroll);
    return () => window.removeEventListener("scroll", handleScroll);
  }, []);

  return (
    <div className="min-h-screen overflow-x-hidden">
      <header
        className={`fixed inset-x-0 top-0 z-50 transition-all duration-300 ${
          isScrolled
            ? "border-b border-border/40 bg-background/80 backdrop-blur-xl py-3"
            : "bg-transparent border-b border-transparent py-5"
        }`}
      >
        <nav className="mx-auto flex max-w-6xl items-center justify-between px-6">
          <a href="#top" className="font-display text-lg font-extrabold tracking-tight">
            ohjay<span className="text-primary">.</span>media
          </a>
          <div className="hidden gap-8 text-sm text-muted-foreground md:flex">
            <a href="#work" className="transition-colors hover:text-primary">
              Work
            </a>
            <a href="#services" className="transition-colors hover:text-primary">
              Services
            </a>
            <a href="#about" className="transition-colors hover:text-primary">
              About
            </a>
          </div>
          <a
            href="#contact"
            className="rounded-full bg-primary px-5 py-2 text-sm font-semibold text-primary-foreground transition-transform hover:scale-105 hover:bg-primary/90"
          >
            Book a shoot
          </a>
        </nav>
      </header>

      {/* Hero */}
      <section id="top" className="relative overflow-hidden px-6 pt-28 pb-12 md:pt-36 md:pb-16">
        {/* Background Image */}
        <div
          className="absolute inset-0 z-0 bg-cover bg-no-repeat"
          style={{ backgroundImage: `url(${heroBg})`, backgroundPosition: "center 20%" }}
        />
        {/* Dark overlay */}
        <div className="absolute inset-0 z-10 bg-black/85" />

        <div
          className="animate-pulse-glow pointer-events-none absolute -top-32 -left-32 size-[34rem] rounded-full bg-primary/20 blur-[140px] z-20"
          aria-hidden
        />
        <div className="relative z-20 mx-auto max-w-4xl text-center flex flex-col items-center">
          <div className="animate-fade-up flex flex-col items-center">
            <p className="mb-6 inline-flex items-center gap-2 rounded-full border border-border px-4 py-1.5 text-xs tracking-[0.28em] text-muted-foreground uppercase">
              <span className="size-1.5 rounded-full bg-primary" /> Videographer · Presenter
            </p>
            <h1 className="font-display text-5xl leading-[0.95] font-extrabold sm:text-6xl md:text-7xl">
              Stories told <span className="text-gradient">in motion</span>, defined by style.
            </h1>
            <p className="mt-6 max-w-xl text-lg text-muted-foreground">
              I'm Ohjay — I shoot, direct and present. From brand films to live hosting, every frame
              is built to make people feel something.
            </p>
            <div className="mt-9 flex flex-wrap gap-4 justify-center">
              <a
                href="#work"
                className="inline-flex items-center gap-2 rounded-full bg-primary px-7 py-3 font-semibold text-primary-foreground transition-transform hover:scale-105 hover:bg-primary/90"
              >
                View the reel <ArrowUpRight className="size-4" />
              </a>
              <a
                href="#contact"
                className="inline-flex items-center gap-2 rounded-full border border-border px-7 py-3 font-semibold transition-colors hover:border-primary hover:text-primary"
              >
                Work with me
              </a>
            </div>
            <dl className="mt-12 flex gap-10 justify-center">
              {[
                ["120+", "Projects shot"],
                ["8 yrs", "On set & on air"],
                ["40+", "Brands hosted"],
              ].map(([n, l]) => (
                <div key={l} className="text-center">
                  <dt className="font-display text-3xl font-bold text-primary">{n}</dt>
                  <dd className="text-xs tracking-widest text-muted-foreground uppercase">{l}</dd>
                </div>
              ))}
            </dl>
          </div>
        </div>
      </section>

      <Marquee
        items={["Brand Films", "Event Coverage", "Presenting", "Music Videos", "Documentary"]}
      />

      {/* Work */}
      <section id="work" className="px-6 py-24">
        <div className="mx-auto max-w-6xl">
          <div className="mb-12 flex flex-wrap items-end justify-between gap-4">
            <div>
              <p className="text-xs tracking-[0.3em] text-primary uppercase">Selected work</p>
              <h2 className="font-display mt-3 text-4xl font-bold md:text-5xl">The portfolio</h2>
            </div>
            <div className="flex items-center gap-6">
              <p className="hidden max-w-sm text-sm text-muted-foreground sm:block">
                Each slot is a ready video placeholder — drop in your uploads and they play right
                here.
              </p>
              <div className="flex gap-2">
                <button
                  type="button"
                  onClick={() => scroll("left")}
                  className="flex size-11 items-center justify-center rounded-full border border-border bg-card transition-colors hover:border-primary hover:text-primary cursor-pointer"
                  aria-label="Scroll left"
                >
                  <ChevronLeft className="size-5" />
                </button>
                <button
                  type="button"
                  onClick={() => scroll("right")}
                  className="flex size-11 items-center justify-center rounded-full border border-border bg-card transition-colors hover:border-primary hover:text-primary cursor-pointer"
                  aria-label="Scroll right"
                >
                  <ChevronRight className="size-5" />
                </button>
              </div>
            </div>
          </div>
          <div className="relative overflow-hidden -mx-6 px-6" ref={emblaRef}>
            <div className="flex gap-6 cursor-grab active:cursor-grabbing">
              {work.map((item, i) => (
                <VideoCard key={item.title} item={item} index={i} onSelect={() => setActiveReelIndex(i)} />
              ))}
            </div>
          </div>
          <div className="mt-8 flex justify-center">
            <button
              type="button"
              onClick={() => setActiveReelIndex(0)}
              className="inline-flex items-center gap-2 rounded-full bg-primary px-7 py-3 font-semibold text-primary-foreground transition-transform hover:scale-105 hover:bg-primary/90 cursor-pointer"
            >
              <Play className="size-4 fill-current" /> Play Reel
            </button>
          </div>
        </div>
      </section>

      {/* Services */}
      <section id="services" className="border-y border-border bg-card/40 px-6 py-24">
        <div className="mx-auto max-w-6xl">
          <p className="text-xs tracking-[0.3em] text-primary uppercase">What I do</p>
          <h2 className="font-display mt-3 mb-12 text-4xl font-bold md:text-5xl">Services</h2>
          <div className="grid gap-7 md:grid-cols-3">
            {services.map(({ icon: Icon, title, copy }, i) => (
              <div
                key={title}
                className="animate-fade-up group rounded-2xl border border-border bg-card p-8 transition-all duration-500 hover:-translate-y-1 hover:border-primary/60 hover:shadow-[var(--shadow-card)]"
                style={{ animationDelay: `${i * 100}ms` }}
              >
                <Icon className="size-7 text-primary" strokeWidth={1.5} />
                <h3 className="mt-6 text-xl font-semibold">{title}</h3>
                <p className="mt-3 text-sm leading-relaxed text-muted-foreground">{copy}</p>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* About */}
      <section id="about" className="px-6 py-24">
        <div className="mx-auto grid max-w-6xl gap-14 md:grid-cols-2">
          <div>
            <p className="text-xs tracking-[0.3em] text-primary uppercase">About</p>
            <h2 className="font-display mt-3 text-4xl leading-tight font-bold md:text-5xl">
              Behind the lens <span className="text-gradient">and in front of it</span>
            </h2>
          </div>
          <div className="space-y-5 text-muted-foreground">
            <p>
              Ohjay Media is the studio of a videographer and presenter who believes a good film
              starts with a good conversation. I plan the story, shoot it, cut it, and when the
              brief calls for it, I host it too.
            </p>
            <p>
              The result is work that feels alive: bold colour, honest faces, and pacing that keeps
              people watching to the last frame.
            </p>
            <div className="flex flex-wrap gap-3 pt-3">
              {["Sony FX Cinema", "Adobe Premiere", "DaVinci Resolve", "Live Hosting"].map((t) => (
                <span
                  key={t}
                  className="rounded-full border border-border px-4 py-1.5 text-xs tracking-wide text-foreground"
                >
                  {t}
                </span>
              ))}
            </div>
          </div>
        </div>
      </section>

      {/* Contact */}
      <section id="contact" className="px-6 pb-24">
        <div className="relative mx-auto max-w-6xl overflow-hidden rounded-[2rem] border border-border bg-card p-12 text-center md:p-20">
          <div
            className="animate-pulse-glow pointer-events-none absolute -bottom-40 left-1/2 size-[30rem] -translate-x-1/2 rounded-full bg-primary/30 blur-[130px]"
            aria-hidden
          />
          <div className="relative">
            <h2 className="font-display text-4xl font-bold md:text-6xl">
              Let's make something <span className="text-gradient">unforgettable</span>
            </h2>
            <p className="mx-auto mt-5 max-w-md text-muted-foreground">
              Available for brand films, events, commercials and hosting worldwide.
            </p>
            <a
              href="mailto:hello@ohjaymedia.com"
              className="mt-9 inline-flex items-center gap-2 rounded-full bg-primary px-8 py-3.5 font-semibold text-primary-foreground transition-transform hover:scale-105 hover:bg-primary/90"
            >
              <Mail className="size-4" /> hello@ohjaymedia.com
            </a>
          </div>
        </div>
      </section>

      <footer className="border-t border-border px-6 py-10">
        <div className="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4">
          <p className="font-display font-bold">
            ohjay<span className="text-primary">.</span>media
          </p>
          <div className="flex gap-5 text-muted-foreground">
            <a href="#top" aria-label="Instagram" className="transition-colors hover:text-primary">
              <Instagram className="size-5" />
            </a>
            <a href="#top" aria-label="YouTube" className="transition-colors hover:text-primary">
              <Youtube className="size-5" />
            </a>
          </div>
          <p className="text-xs text-muted-foreground">© 2026 Ohjay Media. All rights reserved.</p>
        </div>
      </footer>

      {activeReelIndex !== null && (
        <ReelsModal
          items={work}
          startIndex={activeReelIndex}
          onClose={() => setActiveReelIndex(null)}
        />
      )}
    </div>
  );
}
