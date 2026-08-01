import { useState } from "react";
import { Play, Film } from "lucide-react";

export type VideoItem = {
  title: string;
  category: string;
  year: string;
  /** Drop in a video file URL (mp4/webm) to replace the placeholder. */
  src?: string;
  poster?: string;
};

export function VideoCard({ item, index = 0 }: { item: VideoItem; index?: number }) {
  const [playing, setPlaying] = useState(false);

  return (
    <article
      className="group animate-fade-up relative overflow-hidden rounded-2xl border border-border bg-card shadow-[var(--shadow-card)]"
      style={{ animationDelay: `${index * 90}ms` }}
    >
      <div className="relative aspect-video overflow-hidden bg-secondary">
        {item.src ? (
          playing ? (
            <video
              src={item.src}
              poster={item.poster}
              controls
              autoPlay
              className="h-full w-full object-cover"
            />
          ) : (
            <button
              type="button"
              onClick={() => setPlaying(true)}
              aria-label={`Play ${item.title}`}
              className="h-full w-full cursor-pointer"
            >
              {item.poster ? (
                <img
                  src={item.poster}
                  alt={item.title}
                  loading="lazy"
                  className="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105"
                />
              ) : null}
              <PlayBadge />
            </button>
          )
        ) : (
          <div className="flex h-full w-full flex-col items-center justify-center gap-3 bg-[radial-gradient(circle_at_50%_120%,color-mix(in_oklab,var(--primary)_35%,transparent),transparent_70%)]">
            <Film className="size-7 text-primary" strokeWidth={1.5} />
            <p className="text-xs tracking-[0.3em] text-muted-foreground uppercase">
              Video placeholder
            </p>
            <PlayBadge />
          </div>
        )}
      </div>

      <div className="flex items-end justify-between gap-4 p-5">
        <div>
          <h3 className="text-lg font-semibold">{item.title}</h3>
          <p className="text-sm text-muted-foreground">{item.category}</p>
        </div>
        <span className="text-xs tracking-widest text-primary">{item.year}</span>
      </div>

      <div className="pointer-events-none absolute inset-0 rounded-2xl ring-1 ring-transparent transition-all duration-500 group-hover:ring-primary/50" />
    </article>
  );
}

function PlayBadge() {
  return (
    <span className="absolute top-1/2 left-1/2 flex size-14 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full bg-[image:var(--gradient-primary)] text-primary-foreground opacity-0 shadow-[var(--shadow-glow)] transition-all duration-500 group-hover:scale-110 group-hover:opacity-100">
      <Play className="size-5 fill-current" />
    </span>
  );
}
