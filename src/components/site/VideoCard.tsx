import { Film, Play } from "lucide-react";

export type VideoItem = {
  title: string;
  category: string;
  year: string;
  /** Drop in a video file URL (mp4/webm) to replace the placeholder. */
  src?: string;
  poster?: string;
};

export function VideoCard({
  item,
  index = 0,
  onSelect,
}: {
  item: VideoItem;
  index?: number;
  onSelect?: () => void;
}) {
  return (
    <article
      onClick={onSelect}
      className="group animate-fade-up relative overflow-hidden rounded-2xl border border-border bg-card aspect-[9/16] w-[230px] sm:w-[260px] md:w-[280px] flex-shrink-0 snap-center cursor-pointer"
      style={{ animationDelay: `${index * 90}ms` }}
    >
      {/* Thumbnail / Placeholder Container */}
      <div className="absolute inset-0 bg-secondary">
        {item.poster ? (
          <img
            src={item.poster}
            alt={item.title}
            loading="lazy"
            className="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105"
          />
        ) : (
          <div className="flex h-full w-full flex-col items-center justify-center gap-3 bg-secondary relative">
            <Film className="size-8 text-primary" strokeWidth={1.5} />
            <p className="text-xs tracking-[0.3em] text-muted-foreground uppercase">
              Reel placeholder
            </p>
          </div>
        )}
        <PlayBadge />
      </div>

      {/* Dark Shroud & Info Overlay */}
      <div className="absolute inset-x-0 bottom-0 z-20 bg-gradient-to-t from-black/90 via-black/50 to-transparent p-6 pt-20 flex flex-col justify-end pointer-events-none">
        <div className="flex items-end justify-between gap-4">
          <div>
            <p className="text-xs tracking-[0.2em] font-medium text-primary uppercase mb-1">{item.category}</p>
            <h3 className="text-lg font-bold text-white leading-tight">{item.title}</h3>
          </div>
          <span className="text-xs font-semibold tracking-wider text-muted-foreground">{item.year}</span>
        </div>
      </div>

      <div className="pointer-events-none absolute inset-0 rounded-2xl ring-1 ring-transparent transition-all duration-500 group-hover:ring-primary/50 z-30" />
    </article>
  );
}

function PlayBadge() {
  return (
    <span className="absolute top-1/2 left-1/2 flex size-14 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full bg-primary text-primary-foreground opacity-80 group-hover:opacity-100 transition-all duration-300 group-hover:scale-110">
      <Play className="size-5 fill-current ml-0.5" />
    </span>
  );
}


