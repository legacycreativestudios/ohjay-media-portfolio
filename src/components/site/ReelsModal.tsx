import { useState, useEffect, useRef, useCallback } from "react";
import { X, Play, Pause, Film, Volume2, VolumeX, ChevronDown, ChevronUp, Loader2 } from "lucide-react";
import useEmblaCarousel from "embla-carousel-react";
import { type VideoItem } from "./VideoCard";

function ReelSlide({
  item,
  isActive,
  isAdjacent,
  isMuted,
  onToggleMute,
  onAutoAdvance,
}: {
  item: VideoItem;
  isActive: boolean;
  isAdjacent: boolean;
  isMuted: boolean;
  onToggleMute: () => void;
  onAutoAdvance: () => void;
}) {
  const videoRef = useRef<HTMLVideoElement>(null);
  const [playing, setPlaying] = useState(false);
  const [isBuffering, setIsBuffering] = useState(false);
  const [progress, setProgress] = useState(0);
  const [showTapFeedback, setShowTapFeedback] = useState<"play" | "pause" | null>(null);

  // Auto-play when slide becomes active
  useEffect(() => {
    const video = videoRef.current;
    if (!video) {
      // If placeholder (no video src), auto-advance after 5 seconds
      if (isActive) {
        const timer = setTimeout(() => {
          onAutoAdvance();
        }, 5000);
        return () => clearTimeout(timer);
      }
      return;
    }

    if (isActive) {
      video.currentTime = 0;
      const playPromise = video.play();
      if (playPromise !== undefined) {
        playPromise
          .then(() => {
            setPlaying(true);
            setIsBuffering(false);
          })
          .catch(() => {
            // Autoplay with sound restricted: fallback to muted autoplay
            video.muted = true;
            video
              .play()
              .then(() => setPlaying(true))
              .catch((err) => console.log("Autoplay deferred:", err));
          });
      }
    } else {
      video.pause();
      setPlaying(false);
      setProgress(0);
      setIsBuffering(false);
    }
  }, [isActive, onAutoAdvance]);

  // Proactive background pre-buffering for adjacent slides
  useEffect(() => {
    const video = videoRef.current;
    if (!video || isActive) return;
    if (isAdjacent && video.readyState < 1) {
      video.load();
    }
  }, [isAdjacent, isActive]);

  // Sync mute state
  useEffect(() => {
    if (videoRef.current) {
      videoRef.current.muted = isMuted;
    }
  }, [isMuted]);

  // Handle Play/Pause toggle
  const handlePlayPause = () => {
    const video = videoRef.current;
    if (!video) return;

    if (playing) {
      video.pause();
      setPlaying(false);
      triggerTapFeedback("pause");
    } else {
      video
        .play()
        .then(() => {
          setPlaying(true);
          triggerTapFeedback("play");
        })
        .catch((err) => console.log(err));
    }
  };

  const triggerTapFeedback = (type: "play" | "pause") => {
    setShowTapFeedback(type);
    setTimeout(() => setShowTapFeedback(null), 500);
  };

  // Video time update for progress bar
  const handleTimeUpdate = () => {
    const video = videoRef.current;
    if (video && video.duration) {
      setProgress((video.currentTime / video.duration) * 100);
    }
  };

  // Auto-scroll to next reel when current video finishes
  const handleVideoEnded = () => {
    onAutoAdvance();
  };

  // Preload strategy: active or adjacent slides preload video stream chunks
  const preloadStrategy = isActive || isAdjacent ? "auto" : "metadata";

  return (
    <div className="relative h-screen w-screen flex items-center justify-center bg-black flex-shrink-0 select-none">
      {item.src ? (
        <div className="relative h-full w-full max-w-[450px] aspect-[9/16] bg-black flex items-center justify-center overflow-hidden">
          <video
            ref={videoRef}
            src={item.src}
            poster={item.poster}
            preload={preloadStrategy}
            muted={isMuted}
            playsInline
            onClick={handlePlayPause}
            onTimeUpdate={handleTimeUpdate}
            onEnded={handleVideoEnded}
            onWaiting={() => setIsBuffering(true)}
            onPlaying={() => {
              setIsBuffering(false);
              setPlaying(true);
            }}
            onCanPlay={() => setIsBuffering(false)}
            className="h-full w-full object-cover cursor-pointer"
          />

          {/* Buffering Spinner */}
          {isBuffering && (
            <div className="absolute inset-0 flex items-center justify-center bg-black/30 pointer-events-none z-30">
              <div className="flex size-14 items-center justify-center rounded-full bg-black/70 text-primary border border-primary/40">
                <Loader2 className="size-7 animate-spin" />
              </div>
            </div>
          )}

          {/* Tap Feedback Animation */}
          {showTapFeedback && (
            <div className="absolute inset-0 flex items-center justify-center pointer-events-none z-30">
              <span className="flex size-20 items-center justify-center rounded-full bg-black/70 text-white border border-white/20">
                {showTapFeedback === "play" ? (
                  <Play className="size-10 fill-current ml-1" />
                ) : (
                  <Pause className="size-10 fill-current" />
                )}
              </span>
            </div>
          )}

          {/* Subtle Pause overlay icon when manually paused */}
          {!playing && !isBuffering && !showTapFeedback && (
            <div className="absolute inset-0 flex items-center justify-center bg-black/25 pointer-events-none z-20">
              <span className="flex size-16 items-center justify-center rounded-full bg-black/60 text-white border border-white/15">
                <Play className="size-8 fill-current ml-1" />
              </span>
            </div>
          )}

          {/* Video Timeline Progress Bar */}
          {isActive && (
            <div className="absolute top-0 inset-x-0 h-1 bg-white/20 z-30">
              <div
                className="h-full bg-primary transition-all duration-100 ease-linear"
                style={{ width: `${progress}%` }}
              />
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

      {/* Slide overlay info & controls */}
      <div className="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/95 via-black/50 to-transparent p-6 pb-12 z-20 pointer-events-none">
        <div className="max-w-[450px] mx-auto w-full flex items-end justify-between">
          <div className="text-white pr-4">
            <span className="inline-block bg-primary/20 border border-primary/40 px-2.5 py-0.5 rounded text-[10px] uppercase font-bold tracking-wider text-primary mb-2 shadow-sm">
              {item.category}
            </span>
            <h3 className="text-lg font-bold drop-shadow-md leading-tight">{item.title}</h3>
            <p className="text-xs text-muted-foreground mt-1">Ohjay Media · {item.year}</p>
          </div>

          <div className="flex flex-col gap-5 pointer-events-auto">
            {item.src && (
              <button
                type="button"
                onClick={onToggleMute}
                className="flex size-12 items-center justify-center rounded-full bg-black/70 text-white hover:bg-black/90 transition-colors border border-white/20 cursor-pointer shadow-lg active:scale-95"
                aria-label={isMuted ? "Unmute video" : "Mute video"}
              >
                {isMuted ? <VolumeX className="size-5" /> : <Volume2 className="size-5 text-primary" />}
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
  
  // Persistent mute state from localStorage
  const [isMuted, setIsMuted] = useState(() => {
    try {
      const saved = localStorage.getItem("ohjay_reel_muted");
      return saved !== null ? JSON.parse(saved) : true;
    } catch {
      return true;
    }
  });

  const [showInstruction, setShowInstruction] = useState(true);

  // Enable loop for infinite smooth reel cycling
  const [emblaRef, emblaApi] = useEmblaCarousel({
    axis: "y",
    align: "start",
    loop: true,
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
    }, 3000);
    return () => clearTimeout(timer);
  }, []);

  useEffect(() => {
    if (selectedIndex !== startIndex) {
      setShowInstruction(false);
    }
  }, [selectedIndex, startIndex]);

  // Keyboard navigation
  useEffect(() => {
    const handleKeyDown = (e: KeyboardEvent) => {
      if (e.key === "Escape") {
        onClose();
      } else if (e.key === "ArrowDown") {
        e.preventDefault();
        emblaApi?.scrollNext();
      } else if (e.key === "ArrowUp") {
        e.preventDefault();
        emblaApi?.scrollPrev();
      } else if (e.key.toLowerCase() === "m") {
        handleToggleMute();
      }
    };

    window.addEventListener("keydown", handleKeyDown);
    return () => window.removeEventListener("keydown", handleKeyDown);
  }, [emblaApi, onClose]);

  // Mouse wheel throttling for desktop
  useEffect(() => {
    if (!emblaApi) return;

    let isThrottled = false;
    const handleWheel = (e: WheelEvent) => {
      e.preventDefault();
      if (isThrottled) return;

      if (Math.abs(e.deltaY) > 25) {
        isThrottled = true;
        if (e.deltaY > 0) {
          emblaApi.scrollNext();
        } else {
          emblaApi.scrollPrev();
        }
        setTimeout(() => {
          isThrottled = false;
        }, 750);
      }
    };

    const container = emblaApi.rootNode();
    container.addEventListener("wheel", handleWheel, { passive: false });
    return () => {
      container.removeEventListener("wheel", handleWheel);
    };
  }, [emblaApi]);

  const handleToggleMute = useCallback(() => {
    setIsMuted((prev: boolean) => {
      const next = !prev;
      try {
        localStorage.setItem("ohjay_reel_muted", JSON.stringify(next));
      } catch (e) {
        // storage ignored
      }
      return next;
    });
  }, []);

  // Auto-advance callback
  const handleAutoAdvance = useCallback(() => {
    if (emblaApi) {
      emblaApi.scrollNext();
    }
  }, [emblaApi]);

  return (
    <div className="fixed inset-0 z-[100] h-screen w-screen bg-black overflow-hidden flex items-center justify-center">
      {/* Top Header: Reel Counter & Close */}
      <div className="absolute top-6 inset-x-6 z-50 flex items-center justify-between pointer-events-none max-w-[500px] mx-auto">
        <span className="bg-black/70 text-white text-xs font-semibold px-3 py-1.5 rounded-full border border-white/10 pointer-events-auto">
          {((selectedIndex % items.length) + items.length) % items.length + 1} / {items.length}
        </span>
        <button
          type="button"
          onClick={onClose}
          className="flex size-11 items-center justify-center rounded-full bg-black/70 text-white hover:bg-black/90 border border-white/15 transition-colors cursor-pointer pointer-events-auto active:scale-95"
          aria-label="Close reels player"
        >
          <X className="size-5" />
        </button>
      </div>

      {/* Navigation arrows (desktop only) */}
      <div className="hidden md:flex absolute right-6 top-1/2 -translate-y-1/2 z-50 flex-col gap-4">
        <button
          type="button"
          onClick={() => emblaApi?.scrollPrev()}
          className="flex size-12 items-center justify-center rounded-full bg-black/70 text-white hover:bg-black/90 border border-white/15 transition-all cursor-pointer hover:border-primary active:scale-95"
          aria-label="Previous reel"
        >
          <ChevronUp className="size-6" />
        </button>
        <button
          type="button"
          onClick={() => emblaApi?.scrollNext()}
          className="flex size-12 items-center justify-center rounded-full bg-black/70 text-white hover:bg-black/90 border border-white/15 transition-all cursor-pointer hover:border-primary active:scale-95"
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
              key={item.title + index}
              item={item}
              isActive={index === selectedIndex}
              isAdjacent={Math.abs(index - selectedIndex) <= 1}
              isMuted={isMuted}
              onToggleMute={handleToggleMute}
              onAutoAdvance={handleAutoAdvance}
            />
          ))}
        </div>
      </div>

      {/* Onboarding Swipe Instruction */}
      {showInstruction && (
        <div className="absolute inset-0 z-40 flex flex-col items-center justify-center bg-black/60 transition-opacity duration-500 pointer-events-none">
          <div className="flex flex-col items-center text-center text-white px-6">
            <div className="animate-bounce mb-4 flex flex-col items-center">
              <ChevronDown className="size-8 text-primary" />
              <ChevronDown className="size-8 text-primary/60 -mt-5" />
            </div>
            <p className="text-lg font-bold tracking-wide uppercase">Auto-playing Reels</p>
            <p className="text-sm text-muted-foreground mt-2">Swipe or scroll anytime to skip</p>
          </div>
        </div>
      )}
    </div>
  );
}
