export default function EmptyState({ title, description, action }) {
    return (
        <div className="flex flex-col items-center px-6 py-16 text-center">
            <h3 className="text-lg font-semibold text-night-text">{title}</h3>
            {description && <p className="mt-3 text-night-muted">{description}</p>}
            {action && <div className="mt-6">{action}</div>}
        </div>
    );
}
