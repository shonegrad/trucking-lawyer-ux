import { ReactNode, useEffect, useId, useRef } from 'react';
import { X } from 'lucide-react';

interface NativeDialogProps {
  open: boolean;
  onClose: () => void;
  title: string;
  subtitle?: string;
  pinnedTop?: ReactNode;
  narrow?: boolean;
  children: ReactNode;
}

export function NativeDialog({
  open,
  onClose,
  title,
  subtitle,
  pinnedTop,
  narrow = false,
  children,
}: NativeDialogProps) {
  const dialogRef = useRef<HTMLDialogElement>(null);
  const titleId = useId();
  const onCloseRef = useRef(onClose);
  onCloseRef.current = onClose;

  useEffect(() => {
    const dialog = dialogRef.current;
    if (!dialog) return;

    if (open && !dialog.open) {
      dialog.showModal();
    } else if (!open && dialog.open) {
      dialog.close();
    }
  }, [open]);

  useEffect(() => {
    const dialog = dialogRef.current;
    if (!dialog) return;

    const handleClose = () => {
      dialog.returnValue = '';
      onCloseRef.current();
    };

    // Progressive enhancement fallback for closedby="any" in browsers lacking native support
    const supportsClosedBy = 'closedBy' in HTMLDialogElement.prototype;
    let pressedOutside = false;

    const isOutside = (e: PointerEvent) => {
      const r = dialog.getBoundingClientRect();
      return (
        e.clientX < r.left ||
        e.clientX > r.right ||
        e.clientY < r.top ||
        e.clientY > r.bottom
      );
    };

    const handlePointerDown = (e: PointerEvent) => {
      if (!supportsClosedBy) pressedOutside = isOutside(e);
    };

    const handlePointerUp = (e: PointerEvent) => {
      if (!supportsClosedBy && pressedOutside && isOutside(e)) {
        dialog.close();
      }
      pressedOutside = false;
    };

    dialog.addEventListener('close', handleClose);
    dialog.addEventListener('pointerdown', handlePointerDown);
    dialog.addEventListener('pointerup', handlePointerUp);

    return () => {
      dialog.removeEventListener('close', handleClose);
      dialog.removeEventListener('pointerdown', handlePointerDown);
      dialog.removeEventListener('pointerup', handlePointerUp);
    };
  }, []);

  return (
    <dialog
      ref={dialogRef}
      aria-labelledby={titleId}
      className={`app-dialog${narrow ? ' app-dialog--narrow' : ''}`}
      {...({ closedby: 'any' } as Record<string, string>)}
    >
      <div className="dialog-header">
        <div>
          <h1 id={titleId} className="dialog-title">
            {title}
          </h1>
          {subtitle && <p className="dialog-subtitle">{subtitle}</p>}
        </div>
        <button
          type="button"
          className="dialog-close"
          onClick={() => dialogRef.current?.close()}
          aria-label="Close dialog"
        >
          <X size={20} aria-hidden="true" />
        </button>
      </div>
      {pinnedTop && <div className="dialog-context-bar">{pinnedTop}</div>}
      <div className="dialog-body">{children}</div>
    </dialog>
  );
}
