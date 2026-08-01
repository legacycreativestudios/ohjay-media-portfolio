import { useState, useEffect, useRef, useCallback } from "react";
import { X, Play, Film, Volume2, VolumeX, ChevronDown, ChevronUp } from "lucide-react";
import useEmblaCarousel from "embla-carousel-react";
import { type VideoItem } from "./VideoCard";

function ReelSlide({
  item,
  isActive,
  isMuted,
  onToggleMute,
}: {
  item: VideoItem;
  isActive: boolean;
  isMuted: boolean;
  onToggleMute: () => void;
}) {
  const videoRef = useRef<HTMLVideoElement>(null);
  const [playing, setPlaying] = useState(false);

  useEffect(() => {
    if (!videoRef.current) return;
    if (isActive) {
      videoRef.current.currentTime = 0;
      videoRef.current.play().catch((err) => console.log("Autoplay blocked:", err));
      setPlaying(true);
    } else {
      videoRef.current.pause();
      setPlaying(false);
    }
  }, [isActive]);

  const handlePlayPause = () => {
    if (!videoRef.current) return;
    if (playing) {
      videoRef.current.pause();
      setPlaying(false);
    } else {
      videoRef.current.play().catch((err) => console.log(err));
      setPlaying(true);
    }
  };

  return (
    <div className="relative h-screen w-screen flex items-center justify-center bg-black flex-shrink-0">
      {item.src ? (
        <div className="relative h-full w-full max-w-[450px] aspect-[9/16] bg-black flex items-center justify-center overflow-hidden">
          <video
            ref={videoRef}
            src={item.src}
            loop
            muted={isMuted}
            playsInline
            onClick={handlePlayPause}
            className="h-full w-full object-cover cursor-pointer"
          />
          {/* Pause overlay icon */}
          {!playing && (
            <div className="absolute inset-0 flex items-center justify-center bg-black/20 pointer-events-none">
              <span className="flex size-16 items-center justify-center rounded-full bg-black/50 text-white">
                <Play className="size-8 fill-current ml-1" />
              </span>
            </div>
          )}
        </div>
      ) : (
        <div className="relative h-full w-full max-w-[450px] aspect-[9/16] bg-secondary flex flex-col items-center justify-center gap-3 border-x border-border/10">
          <Film className="size-12 text-primary animate-pulse" />
          <p className="text-sm tracking-[0.3em] text-muted-foreground uppercase">
            Reel placeholder
          </p>
        </div>
      )}

      {/* Slide overlay controls */}
      <div className="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent p-6 pb-12 z-20 pointer-events-none">
        <div className="max-w-[450px] mx-auto w-full flex items-end justify-between">
          <div className="text-white">
            <span className="inline-block bg-primary/20 border border-primary/30 px-2.5 py-0.5 rounded text-[10px] uppercase tracking-wider text-primary mb-2">
              {item.category}
            </span>
            <h3 className="text-lg font-bold">{item.title}</h3>
            <p className="text-xs text-muted-foreground mt-1">Ohjay Media · {item.year}</p>
          </div>

          <div className="flex flex-col gap-5 pointer-events-auto">
            {item.src && (
              <button
                type="button"
                onClick={onToggleMute}
                className="flex size-12 items-center justify-center rounded-full bg-black/50 text-white hover:bg-black/85 transition-colors border border-white/10 cursor-pointer"
                aria-label={isMuted ? "Unmute video" : "Mute video"}
              >
                {isMuted ? <VolumeX className="size-5" /> : <Volume2 className="size-5" />}
              </button>
            )}
          </div>
        </div>
      </div>
    </div>
  );
}

export function ReelsModal({
  items,
  startIndex,
  onClose,
}: {
  items: VideoItem[];
  startIndex: number;
  onClose: () => void;
}) {
  const [selectedIndex, setSelectedIndex] = useState(startIndex);
  const [isMuted, setIsMuted] = useState(true);
  const [showInstruction, setShowInstruction] = useState(true);

  const [emblaRef, emblaApi] = useEmblaCarousel({
    axis: "y",
    align: "start",
    loop: false,
    startIndex: startIndex,
  });

  useEffect(() => {
    if (!emblaApi) return;
    const onSelect = () => {
      setSelectedIndex(emblaApi.selectedScrollSnap());
    };
    emblaApi.on("select", onSelect);
    onSelect();
  }, [emblaApi]);

  useEffect(() => {
    const timer = setTimeout(() => {
      setShowInstruction(false);
    }, 3500);
    return () => clearTimeout(timer);
  }, []);

  useEffect(() => {
    if (selectedIndex !== startIndex) {
      setShowInstruction(false);
    }
  }, [selectedIndex, startIndex]);

  useEffect(() => {
    if (!emblaApi) return;

    let isThrottled = false;
    const handleWheel = (e: WheelEvent) => {
      e.preventDefault();
      if (isThrottled) return;

      if (Math.abs(e.deltaY) > 30) {
        isThrottled = true;
        if (e.deltaY > 0) {
          emblaApi.scrollNext();
        } else {
          emblaApi.scrollPrev();
        }
        setTimeout(() => {
          isThrottled = false;
        }, 850);
      }
    };

    const container = emblaApi.rootNode();
    container.addEventListener("wheel", handleWheel, { passive: false });
    return () => {
      container.removeEventListener("wheel", handleWheel);
    };
  }, [emblaApi]);

  const handleToggleMute = useCallback(() => {
    setIsMuted((prev) => !prev);
  }, []);

  return (
    <div className="fixed inset-0 z-[100] h-screen w-screen bg-black overflow-hidden flex items-center justify-center">
      {/* Close button */}
      <button
        type="button"
        onClick={onClose}
        className="absolute top-6 right-6 z-50 flex size-12 items-center justify-center rounded-full bg-black/50 text-white hover:bg-black/80 border border-white/10 transition-colors cursor-pointer"
        aria-label="Close reels player"
      >
        <X className="size-6" />
      </button>

      {/* Navigation arrows (desktop only) */}
      <div className="hidden md:flex absolute right-6 top-1/2 -translate-y-1/2 z-50 flex-col gap-4">
        <button
          type="button"
          onClick={() => emblaApi?.scrollPrev()}
          disabled={selectedIndex === 0}
          className="flex size-12 items-center justify-center rounded-full bg-black/50 text-white hover:bg-black/85 disabled:opacity-30 disabled:cursor-not-allowed border border-white/10 transition-colors cursor-pointer"
          aria-label="Previous reel"
        >
          <ChevronUp className="size-6" />
        </button>
        <button
          type="button"
          onClick={() => emblaApi?.scrollNext()}
          disabled={selectedIndex === items.length - 1}
          className="flex size-12 items-center justify-center rounded-full bg-black/50 text-white hover:bg-black/85 disabled:opacity-30 disabled:cursor-not-allowed border border-white/10 transition-colors cursor-pointer"
          aria-label="Next reel"
        >
          <ChevronDown className="size-6" />
        </button>
      </div>

      {/* Embla Viewport */}
      <div className="h-full w-full overflow-hidden" ref={emblaRef}>
        <div className="flex flex-col h-full">
          {items.map((item, index) => (
            <ReelSlide
              key={item.title}
              item={item}
              isActive={index === selectedIndex}
              isMuted={isMuted}
              onToggleMute={handleToggleMute}
            />
          ))}
        </div>
      </div>

      {showInstruction && (
        <div className="absolute inset-0 z-40 flex flex-col items-center justify-center bg-black/60 backdrop-blur-xs transition-opacity duration-500 pointer-events-none">
          <div className="flex flex-col items-center text-center text-white px-6">
            <div className="animate-bounce mb-4 flex flex-col items-center">
              <ChevronDown className="size-8 text-primary" />
              <ChevronDown className="size-8 text-primary/60 -mt-5" />
            </div>
            <p className="text-lg font-bold tracking-wide uppercase">Swipe Up / Scroll Down</p>
            <p className="text-sm text-muted-foreground mt-2">for the next video</p>
          </div>
        </div>
      )}
    </div>
  );
}
