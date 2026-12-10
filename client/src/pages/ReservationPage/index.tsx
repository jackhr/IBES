import { useEffect, useState } from "react";
import { siteData } from "../../data/siteData";
import "./ReservationPage.scss";

const MAINTENANCE_MODE = window.__APP_CONFIG__?.reservationMaintenance === true;

const INTEGRATOR_SCRIPT_SRC =
  "https://ibes-car-rental-and-taxi-service.hqrentals.app/public/car-rental/integrations/assets/integrator";
const INTEGRATOR_LINK = "https://ibes-car-rental-and-taxi-service.hqrentals.app/public/car-rental/integrations";
const BRAND_ID = "l8ivujtj-69ui-2yks-znlo-jubptz7rrmul";

export default function ReservationPage() {
  const [loadError, setLoadError] = useState(false);

  useEffect(() => {
    if (MAINTENANCE_MODE) return;

    const triggerIntegrator = () => {
      document.dispatchEvent(new Event("hqrs:integrator:trigger"));
    };

    const existingScript = document.querySelector<HTMLScriptElement>("script[data-hq-integrator='true']");

    if (existingScript) {
      triggerIntegrator();
      return;
    }

    const script = document.createElement("script");
    script.src = INTEGRATOR_SCRIPT_SRC;
    script.async = true;
    script.dataset.hqIntegrator = "true";
    script.onload = () => triggerIntegrator();
    script.onerror = () => setLoadError(true);

    document.body.appendChild(script);
  }, []);

  return (
    <>
      <section className="general-header">
        <h1>Reservation</h1>
      </section>

      <section id="reservation-steps">
        <div className="inner">
          {MAINTENANCE_MODE ? (
            <div className="reservation-maintenance">
              <span className="reservation-maintenance__badge">Scheduled maintenance</span>
              <h2>Online booking is temporarily unavailable</h2>
              <p>
                We're carrying out routine maintenance on our reservation system to keep things running smoothly.
                Online bookings will be back shortly.
              </p>
              <p>
                In the meantime, we're happy to book for you. Call{" "}
                <a href={`tel:${siteData.phone.replace(/[^\d+]/g, "")}`}>{siteData.phone}</a> or email{" "}
                <a href={`mailto:${siteData.email}`}>{siteData.email}</a>.
              </p>
              <p className="reservation-maintenance__note">Thank you for your patience.</p>
            </div>
          ) : (
            <>
              {loadError ? (
                <p style={{ margin: 0 }}>Booking module failed to load. Please refresh or contact us directly.</p>
              ) : null}
              <div
                className="hq-rental-software-integration"
                data-integrator_link={INTEGRATOR_LINK}
                data-brand={BRAND_ID}
                data-snippet="reservations"
                data-skip_language=""
                data-rate_type_uuid=""
                data-referral=""
                data-enable_auto_language_update=""
              />
            </>
          )}
        </div>
      </section>
    </>
  );
}
