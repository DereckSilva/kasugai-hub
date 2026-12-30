export default function Timeline({ items }) {
    return (
        <ol className="space-y-5 border-l border-night-700 pl-5">
            {items.map((item, index) => (
                <li key={`${item.title}-${index}`}>
                    <p className="font-semibold text-night-text">{item.title}</p>
                    <p className="text-sm text-night-muted">{item.date}</p>
                </li>
            ))}
        </ol>
    );
}
