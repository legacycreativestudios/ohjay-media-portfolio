import { useState } from "react";
import { createFileRoute, Link } from "@tanstack/react-router";
import { Video, Radio, Mic, Film, Sparkles, Mail, Instagram, Youtube, ArrowUpRight, Award, CheckCircle2, HeartHandshake, Play, Pause } from "lucide-react";
import { Header } from "@/components/site/Header";

const img8270 = "/IMG_8270.webp";
const img8272 = "/IMG_8272.webp";
const img8273 = "/IMG_8273.webp";
const img8274 = "/IMG_8274.webp";

export const Route = createFileRoute("/about")({
  head: () => ({
    meta: [
      { title: "About — Favour Emmanuel (Ohjay Media)" },
      {
        name: "description",
        content:
          "Learn about Favour Emmanuel — Creative Video Editor, Videographer, Radio/TV Anchor and Voiceover Artist.",
      },
      { property: "og:title", content: "About — Favour Emmanuel (Ohjay Media)" },
      {
        property: "og:description",
        content: "Storyteller by craft — shaping moments into immersive visual and audio narratives.",
      },
    ],
  }),
  component: AboutPage,
});

const roles = [
  { icon: Video, title: "Creative Video Editor", desc: "Crafting raw footage into rhythm-driven narratives with precision pacing and color grading." },
  { icon: Film, title: "Videographer", desc: "Capturing cinematic visuals across brand campaigns, documentaries, and live events." },
  { icon: Radio, title: "Radio / TV Anchor", desc: "Engaging viewers & listeners on air with warmth, quick wit, and authoritative poise." },
  { icon: Mic, title: "Voiceover Artist", desc: "Delivering dynamic vocal performances for commercials, documentaries, and digital promos." },
];

const pillars = [
  { title: "Empathy First", desc: "We focus on the 'why' behind the story so it touches hearts before appealing to minds." },
  { title: "Full Post-Production", desc: "From conceptual storyboarding to sound design and final color delivery." },
  { title: "Strategic Clarity", desc: "Visuals crafted with audience retention and brand positioning at their core." },
  { title: "End-to-End Care", desc: "Trusted by clients for transparent communication, speed, and standard excellence." },
];

function AboutPage() {
  const [selectedImg, setSelectedImg] = useState<string | null>(null);

  return (
    <div className="min-h-screen overflow-x-hidden bg-background">
      <Header />

      {/* Hero Header */}
      <section className="relative px-6 pt-36 pb-16 overflow-hidden">
        <div
          className="animate-pulse-glow pointer-events-none absolute -top-24 left-1/2 -translate-x-1/2 size-[36rem] rounded-full bg-primary/15 blur-[160px] z-0"
          aria-hidden
        />
        <div className="relative z-10 mx-auto max-w-4xl text-center">
          <p className="mb-4 inline-flex items-center gap-2 rounded-full border border-border bg-card/60 px-4 py-1.5 text-xs tracking-[0.25em] text-primary uppercase backdrop-blur-sm">
            <Sparkles className="size-3.5" /> Storyteller by Craft
          </p>
          <h1 className="font-display text-5xl leading-[1.02] font-extrabold sm:text-6xl md:text-7xl">
            Hey, I'm <span className="text-gradient">Favour Emmanuel</span>
          </h1>
          <p className="mt-6 text-xl md:text-2xl text-muted-foreground max-w-2xl mx-auto font-light leading-relaxed">
            A creative video editor, videographer, Radio/TV Anchor and voiceover artist who shapes moments into immersive narratives.
          </p>
        </div>
      </section>

      {/* Main Grid: Copy + Featured Image Gallery */}
      <section className="px-6 py-12">
        <div className="mx-auto max-w-6xl grid gap-12 lg:grid-cols-12 items-start">
          {/* Left Column: Detailed Copy */}
          <div className="lg:col-span-7 space-y-8">
            <div className="p-2 md:p-4">
              <h2 className="font-display text-3xl md:text-4xl font-bold mb-6 text-foreground">
                Bringing stories to life through meaningful visual storytelling.
              </h2>
              
              <div className="space-y-6 text-base md:text-lg text-muted-foreground leading-relaxed">
                <p>
                  I partner with brands, creators, and individuals to bring their work to life through meaningful visual storytelling.
                </p>
                <p>
                  From concept to final edit, I handle the full post-production process — weaving raw footage into compelling narratives that connect with audiences emotionally and strategically.
                </p>
                <p>
                  Whether it’s a short social media reel, a full-length documentary, or an event recap, I focus on the <strong className="text-foreground font-semibold">why behind the work</strong>, not just the what. My strength lies in understanding what matters to clients and crafting visuals that amplify their message and inspire engagement across the board.
                </p>
                <p className="border-l-2 border-primary pl-4 italic text-foreground/90 font-medium">
                  "Clients trust me to bring clarity, creativity, and care to their stories — so their message does not just reach people, it moves them."
                </p>
              </div>
            </div>

            {/* Core Craft Breakdown */}
            <div className="grid sm:grid-cols-2 gap-4">
              {roles.map(({ icon: Icon, title, desc }) => (
                <div key={title} className="rounded-2xl border border-border/50 bg-card/30 p-6 transition-all hover:border-primary/50">
                  <div className="size-10 rounded-xl bg-primary/10 flex items-center justify-center text-primary mb-4">
                    <Icon className="size-5" />
                  </div>
                  <h3 className="font-display font-semibold text-lg text-foreground">{title}</h3>
                  <p className="text-sm text-muted-foreground mt-2 leading-relaxed">{desc}</p>
                </div>
              ))}
            </div>
          </div>

          {/* Right Column: Interactive Gallery */}
          <div className="lg:col-span-5 space-y-6">
            <div className="relative group overflow-hidden rounded-3xl border border-border/40">
              <img
                src={img8273}
                alt="Favour Emmanuel"
                className="w-full aspect-[4/5] object-cover transition-transform duration-700 group-hover:scale-105"
              />
              <div className="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent flex items-end p-6">
                <div>
                  <span className="text-xs uppercase tracking-widest text-primary font-semibold">Favour Emmanuel</span>
                  <p className="text-sm text-white/80">On Set & On Air</p>
                </div>
              </div>
            </div>

            {/* Thumbnail Grid */}
            <div className="grid grid-cols-3 gap-3">
              {[
                { src: img8270, label: "Anchor & Presenter" },
                { src: img8272, label: "Studio Direction" },
                { src: img8274, label: "Behind The Scenes" },
              ].map((item, index) => (
                <button
                  key={index}
                  onClick={() => setSelectedImg(item.src)}
                  className="relative group overflow-hidden rounded-2xl border border-border bg-card cursor-pointer focus:outline-none focus:ring-2 focus:ring-primary"
                >
                  <img
                    src={item.src}
                    alt={item.label}
                    className="w-full aspect-square object-cover transition-transform duration-500 group-hover:scale-110"
                  />
                  <div className="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                    <span className="text-[10px] text-white font-medium px-2 py-1 bg-black/60 rounded-full backdrop-blur-xs text-center">
                      View
                    </span>
                  </div>
                </button>
              ))}
            </div>
          </div>
        </div>
      </section>

      {/* Why Clients Trust Favour Section */}
      <section className="px-6 py-20 border-t border-border bg-card/30">
        <div className="mx-auto max-w-6xl">
          <div className="text-center max-w-2xl mx-auto mb-16">
            <p className="text-xs tracking-[0.3em] text-primary uppercase font-semibold">The Difference</p>
            <h2 className="font-display mt-3 text-3xl md:text-5xl font-bold">
              Clarity, Creativity & Care
            </h2>
            <p className="mt-4 text-muted-foreground">
              Every project is handled with strategic intention and emotional storytelling.
            </p>
          </div>

          <div className="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            {pillars.map((p, i) => (
              <div key={p.title} className="rounded-2xl border border-border bg-card p-6 flex flex-col justify-between">
                <div>
                  <span className="text-3xl font-display font-extrabold text-primary/40 mb-2 block">0{i + 1}</span>
                  <h3 className="font-display text-xl font-bold text-foreground mb-2">{p.title}</h3>
                  <p className="text-sm text-muted-foreground leading-relaxed">{p.desc}</p>
                </div>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* Lightbox Modal */}
      {selectedImg && (
        <div
          className="fixed inset-0 z-50 flex items-center justify-center bg-black/90 p-4 backdrop-blur-md"
          onClick={() => setSelectedImg(null)}
        >
          <div className="relative max-w-4xl max-h-[90vh] overflow-hidden rounded-2xl">
            <img src={selectedImg} alt="Enlarged view" className="w-full h-full object-contain max-h-[85vh]" />
            <button
              onClick={() => setSelectedImg(null)}
              className="absolute top-4 right-4 text-white bg-black/60 rounded-full p-2 hover:bg-black"
            >
              ✕
            </button>
          </div>
        </div>
      )}

      {/* CTA Section */}
      <section className="px-6 py-20 border-t border-border/40">
        <div className="relative mx-auto max-w-4xl text-center">
          <h2 className="font-display text-3xl md:text-5xl font-extrabold tracking-tight">
            Ready to create work that <span className="text-primary">moves people</span>?
          </h2>
          <p className="mt-4 text-muted-foreground text-base max-w-xl mx-auto">
            Let's talk about your next video production, event anchor project, or voiceover request.
          </p>
          <div className="mt-8 flex flex-wrap justify-center gap-4">
            <a
              href="mailto:ohjaymedia@gmail.com"
              className="inline-flex items-center gap-2 rounded-full bg-primary px-8 py-3.5 font-semibold text-primary-foreground transition-transform hover:scale-105 hover:bg-primary/90"
            >
              <Mail className="size-4" /> Start a Conversation
            </a>
            <Link
              to="/"
              hash="work"
              className="inline-flex items-center gap-2 rounded-full border border-border px-8 py-3.5 font-semibold transition-colors hover:border-primary hover:text-primary"
            >
              Explore Portfolio <ArrowUpRight className="size-4" />
            </Link>
          </div>
        </div>
      </section>

      {/* Footer */}
      <footer className="border-t border-border px-6 py-10">
        <div className="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4">
          <Link to="/" className="flex items-center gap-2">
            <img src="/logo.png" alt="Ohjay Media" className="h-7 w-auto object-contain" />
          </Link>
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
    </div>
  );
}
