export function Marquee({ items }: { items: string[] }) {
  const loop = [...items, ...items];
  return (
    <div className="relative overflow-hidden border-y border-border py-5">
      <div className="animate-marquee flex w-max gap-10 whitespace-nowrap">
        {loop.map((item, i) => (
          <span
            key={`${item}-${i}`}
            className="font-display text-sm tracking-[0.35em] text-muted-foreground uppercase"
          >
            {item}
            <span className="ml-10 text-primary">✳</span>
          </span>
        ))}
      </div>
    </div>
  );
}
