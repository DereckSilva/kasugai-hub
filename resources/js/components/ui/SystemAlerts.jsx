import Alert from '@/components/ui/Alert';

/**
 * Alertas do sistema (notificações não lidas), empilhados no canto superior direito.
 * Cada alerta sai da lista quando é dispensado.
 */
export default function SystemAlerts({ notifications = [], onDismiss }) {
    if (notifications.length === 0) {
        return null;
    }

    return (
        <div aria-live="polite" className="fixed top-4 right-4 left-4 z-50 flex flex-col gap-3 sm:left-auto sm:w-96">
            {notifications.map((notification) => (
                <div key={notification.id} className="rounded-xl bg-white shadow-lg dark:bg-night-800">
                    <Alert
                        title={notification.title}
                        actions={
                            <button type="button" onClick={() => onDismiss(notification.id)} className="hover:underline">
                                Dispensar
                            </button>
                        }
                    >
                        {notification.message}
                    </Alert>
                </div>
            ))}
        </div>
    );
}
