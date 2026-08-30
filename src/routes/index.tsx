import { useState, useEffect, useRef, useCallback } from "react";
import useEmblaCarousel from "embla-carousel-react";
import { createFileRoute } from "@tanstack/react-router";
import { ArrowUpRight, Camera, Mic, Sparkles, Instagram, Mail, Youtube, ChevronLeft, ChevronRight, Play, Send, CheckCircle2, Loader2 } from "lucide-react";

import heroBg from "@/assets/hero-bg.webp";
import { Header } from "@/components/site/Header";
import { VideoCard, type VideoItem } from "@/components/site/VideoCard";
import { ReelsModal } from "@/components/site/ReelsModal";
import { Marquee } from "@/components/site/Marquee";
import { fetchReels, DEFAULT_REELS, submitContactInquiry } from "@/lib/api";

export const Route = createFileRoute("/")({
  head: () => ({
    meta: [
      { title: "Ohjay Media — Creative Videographer" },
      {
        name: "description",
        content:
          "Ohjay Media is the creative studio of Favour Emmanuel, crafting cinematic brand films, commercials, and visual stories.",
      },
      { property: "og:title", content: "Ohjay Media — Creative Videographer" },
      {
        property: "og:description",
        content: "Cinematic brand films, commercials, and visual storytelling by Favour Emmanuel.",
      },
    ],
  }),
  component: Index,
});

const services = [
  {
    icon: Camera,
    title: "Videography",
    copy: "Concept to final cut — brand films, commercials, events and music videos shot with cinematic intent.",
  },
  {
    icon: Mic,
    title: "Radio/TV Anchor & Voice Over Artist",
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
  const [work, setWork] = useState<VideoItem[]>(DEFAULT_REELS);
  const [isLoadingReels, setIsLoadingReels] = useState(true);
  const [activeReelIndex, setActiveReelIndex] = useState<number | null>(null);

  // Contact Form State
  const [contactName, setContactName] = useState("");
  const [contactEmail, setContactEmail] = useState("");
  const [contactService, setContactService] = useState("Brand Film");
  const [contactMessage, setContactMessage] = useState("");
  const [isSubmitting, setIsSubmitting] = useState(false);
  const [submitStatus, setSubmitStatus] = useState<{ type: "success" | "error"; text: string } | null>(null);

  const [emblaRef, emblaApi] = useEmblaCarousel({
    align: "start",
    loop: true,
    dragFree: true,
  });

  // Auto-scroll homepage reels carousel
  useEffect(() => {
    if (!emblaApi) return;
    const interval = setInterval(() => {
      emblaApi.scrollNext();
    }, 4000);

    return () => clearInterval(interval);
  }, [emblaApi]);

  // Load dynamic reels from backend
  useEffect(() => {
    let isMounted = true;
    fetchReels()
      .then((items) => {
        if (isMounted && items && items.length > 0) {
          setWork(items);
        }
      })
      .catch((err) => console.log("Reels API sync:", err))
      .finally(() => {
        if (isMounted) setIsLoadingReels(false);
      });

    return () => {
      isMounted = false;
    };
  }, []);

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

  const handleContactSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!contactName || !contactEmail || !contactMessage) return;

    setIsSubmitting(true);
    setSubmitStatus(null);

    const res = await submitContactInquiry({
      name: contactName,
      email: contactEmail,
      service: contactService,
      message: contactMessage,
    });

    setIsSubmitting(false);
    if (res.success) {
      setSubmitStatus({ type: "success", text: res.message });
      setContactName("");
      setContactEmail("");
      setContactMessage("");
    } else {
      setSubmitStatus({ type: "error", text: res.message });
    }
  };

  return (
    <div className="min-h-screen overflow-x-hidden">
      <Header />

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
              <span className="size-1.5 rounded-full bg-primary" /> Creative Videographer
            </p>
            <h1 className="font-display text-5xl leading-[0.95] font-extrabold sm:text-6xl md:text-7xl">
              Stories told <span className="text-gradient">in motion</span>, defined by style.
            </h1>
            <p className="mt-6 max-w-xl text-lg text-muted-foreground">
              My name is Favour Emmanuel — I shoot, direct and create. From brand films to commercial storytelling, every frame is built to make people feel something.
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
          </div>
        </div>
      </section>

      <Marquee
        items={["Brand Films", "Event Coverage", "TV/Radio Anchor", "Voiceover Artiste", "Music Videos", "Documentary"]}
      />

      {/* Work Section */}
      <section id="work" className="px-6 py-24">
        <div className="mx-auto max-w-6xl">
          <div className="mb-12 flex flex-wrap items-end justify-between gap-4">
            <div>
              <p className="text-xs tracking-[0.3em] text-primary uppercase">Selected work</p>
              <h2 className="font-display mt-3 text-4xl font-bold md:text-5xl">The portfolio</h2>
            </div>
            <div className="flex items-center gap-6">
              <p className="hidden max-w-sm text-sm text-muted-foreground sm:block">
                Tap any card to launch the seamless full-screen Reels player.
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
                <VideoCard
                  key={item.title + i}
                  item={item}
                  index={i}
                  onSelect={() => setActiveReelIndex(i)}
                />
              ))}
            </div>
          </div>

          <div className="mt-8 flex justify-center">
            <button
              type="button"
              onClick={() => setActiveReelIndex(0)}
              className="inline-flex items-center gap-2 rounded-full bg-primary px-7 py-3 font-semibold text-primary-foreground transition-transform hover:scale-105 hover:bg-primary/90 cursor-pointer shadow-lg"
            >
              <Play className="size-4 fill-current" /> Play Full Reels
            </button>
          </div>
        </div>
      </section>

      {/* Services Section */}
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

      {/* About Section */}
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
              Ohjay Media is the creative studio of Favour Emmanuel, who believes a great story
              starts with intention and genuine connection. I plan the narrative, direct the vision,
              and craft every cut to make an impact.
            </p>
            <p>
              The result is work that feels alive: bold colour, honest faces, and pacing that keeps
              people watching to the last frame.
            </p>
            <div className="flex flex-wrap gap-3 pt-3">
              {["Sony FX Cinema", "Adobe Premiere", "DaVinci Resolve", "TV/Radio Anchor", "Voiceover Artiste"].map((t) => (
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

      {/* Contact Section - De-carded & Clean */}
      <section id="contact" className="px-6 pb-28 pt-8 border-t border-border/40">
        <div className="relative mx-auto max-w-6xl">
          <div className="grid gap-12 lg:grid-cols-2 items-start">
            <div>
              <span className="inline-flex items-center gap-2 rounded-full bg-primary/10 border border-primary/20 px-3.5 py-1 text-xs font-semibold text-primary uppercase tracking-wider mb-4">
                Get In Touch
              </span>
              <h2 className="font-display text-4xl font-extrabold md:text-5xl tracking-tight">
                Let's make something <span className="text-primary">unforgettable</span>
              </h2>
              <p className="mt-4 max-w-md text-muted-foreground leading-relaxed">
                Available for brand films, commercials, music videos, event coverage, and hosting worldwide. Send a message or email directly.
              </p>
              <div className="mt-8 flex flex-col gap-4">
                <a
                  href="mailto:ohjaymedia@gmail.com"
                  className="inline-flex items-center gap-3 text-foreground hover:text-primary transition-colors text-base font-medium"
                >
                  <span className="flex size-10 items-center justify-center rounded-full bg-primary/15 text-primary">
                    <Mail className="size-4" />
                  </span>
                  ohjaymedia@gmail.com
                </a>
              </div>
            </div>

            {/* Interactive Inquiry Form - Decarded */}
            <div className="w-full">
              {submitStatus?.type === "success" ? (
                <div className="flex flex-col items-center justify-center text-center py-10 space-y-4">
                  <div className="flex size-16 items-center justify-center rounded-full bg-primary/20 text-primary">
                    <CheckCircle2 className="size-8" />
                  </div>
                  <h3 className="text-xl font-bold">Message Received</h3>
                  <p className="text-sm text-muted-foreground max-w-xs">{submitStatus.text}</p>
                  <button
                    type="button"
                    onClick={() => setSubmitStatus(null)}
                    className="mt-4 rounded-full bg-primary px-6 py-2 text-xs font-semibold text-primary-foreground hover:bg-primary/90 cursor-pointer"
                  >
                    Send Another Inquiry
                  </button>
                </div>
              ) : (
                <form onSubmit={handleContactSubmit} className="space-y-4">
                  {submitStatus?.type === "error" && (
                    <div className="rounded-lg bg-destructive/15 border border-destructive/30 p-3 text-xs text-destructive">
                      {submitStatus.text}
                    </div>
                  )}
                  <div>
                    <label className="block text-xs font-semibold uppercase tracking-wider text-muted-foreground mb-1.5">
                      Your Name *
                    </label>
                    <input
                      type="text"
                      required
                      value={contactName}
                      onChange={(e) => setContactName(e.target.value)}
                      placeholder="e.g. Alex Johnson"
                      className="w-full rounded-xl border border-border/70 bg-card/50 px-4 py-2.5 text-sm text-foreground placeholder:text-muted-foreground/50 focus:border-primary focus:bg-card focus:outline-none focus:ring-1 focus:ring-primary transition-all"
                    />
                  </div>
                  <div>
                    <label className="block text-xs font-semibold uppercase tracking-wider text-muted-foreground mb-1.5">
                      Email Address *
                    </label>
                    <input
                      type="email"
                      required
                      value={contactEmail}
                      onChange={(e) => setContactEmail(e.target.value)}
                      placeholder="alex@company.com"
                      className="w-full rounded-xl border border-border/70 bg-card/50 px-4 py-2.5 text-sm text-foreground placeholder:text-muted-foreground/50 focus:border-primary focus:bg-card focus:outline-none focus:ring-1 focus:ring-primary transition-all"
                    />
                  </div>
                  <div>
                    <label className="block text-xs font-semibold uppercase tracking-wider text-muted-foreground mb-1.5">
                      Service of Interest
                    </label>
                    <select
                      value={contactService}
                      onChange={(e) => setContactService(e.target.value)}
                      className="w-full rounded-xl border border-border/70 bg-card px-4 py-2.5 text-sm text-foreground focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary transition-all"
                    >
                      <option value="Brand Film">Brand Film</option>
                      <option value="Commercial">Product Commercial</option>
                      <option value="Event Coverage">Event Coverage</option>
                      <option value="Music Video">Music Video</option>
                      <option value="TV/Radio Anchor">TV/Radio Anchor & Voiceover</option>
                      <option value="Creative Direction">Creative Direction</option>
                    </select>
                  </div>
                  <div>
                    <label className="block text-xs font-semibold uppercase tracking-wider text-muted-foreground mb-1.5">
                      Project Details / Message *
                    </label>
                    <textarea
                      required
                      rows={3}
                      value={contactMessage}
                      onChange={(e) => setContactMessage(e.target.value)}
                      placeholder="Tell me about your timeline, vision, and deliverables..."
                      className="w-full rounded-xl border border-border/70 bg-card/50 px-4 py-2.5 text-sm text-foreground placeholder:text-muted-foreground/50 focus:border-primary focus:bg-card focus:outline-none focus:ring-1 focus:ring-primary transition-all resize-none"
                    />
                  </div>
                  <button
                    type="submit"
                    disabled={isSubmitting}
                    className="w-full inline-flex items-center justify-center gap-2 rounded-full bg-primary px-6 py-3 font-semibold text-primary-foreground transition-transform hover:scale-[1.02] hover:bg-primary/90 disabled:opacity-50 cursor-pointer"
                  >
                    {isSubmitting ? (
                      <>
                        <Loader2 className="size-4 animate-spin" /> Sending...
                      </>
                    ) : (
                      <>
                        <Send className="size-4" /> Send Project Inquiry
                      </>
                    )}
                  </button>
                </form>
              )}
            </div>
          </div>
        </div>
      </section>

      <footer className="border-t border-border px-6 py-10">
        <div className="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4">
          <a href="#top" className="flex items-center gap-2">
            <img src="/logo.png" alt="Ohjay Media" className="h-7 w-auto object-contain" />
          </a>
          <div className="flex items-center gap-5 text-muted-foreground">
            <a href="#top" aria-label="Instagram" className="transition-colors hover:text-primary">
              <Instagram className="size-5" />
            </a>
            <a href="#top" aria-label="YouTube" className="transition-colors hover:text-primary">
              <Youtube className="size-5" />
            </a>
            <a href="/admin" className="text-xs hover:text-primary transition-colors border-l border-border/50 pl-5">
              Studio CMS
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
