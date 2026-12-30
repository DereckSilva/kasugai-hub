const iconProps = {
    width: 20,
    height: 20,
    viewBox: '0 0 24 24',
    fill: 'none',
    stroke: 'currentColor',
    strokeWidth: 2,
    strokeLinecap: 'round',
    strokeLinejoin: 'round',
    'aria-hidden': true,
};

export function ListIcon() {
    return (
        <svg {...iconProps}>
            <rect x="4" y="4" width="16" height="16" rx="2" />
            <path d="M8 9h8M8 12h8M8 15h8" />
        </svg>
    );
}

export function CheckIcon() {
    return (
        <svg {...iconProps}>
            <path d="m5 12 5 5 9-10" />
        </svg>
    );
}
