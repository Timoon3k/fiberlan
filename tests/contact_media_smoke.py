"""Verify form delivery, media withdrawal and continuous logos in local WordPress."""
import argparse
import shutil
from pathlib import Path
from urllib.parse import urlsplit
from uuid import uuid4

from playwright.sync_api import expect, sync_playwright


def verify_contact(browser, base, inbox, password):
    admin = browser.new_page()
    admin.goto(base + "/wp-login.php")
    admin.locator("#user_login").fill("fiberlan-editor")
    admin.locator("#user_pass").fill(password.read_text().strip())
    admin.locator("#wp-submit").click()
    admin.wait_for_url("**/wp-admin/**")
    settings = base + "/wp-admin/admin.php?page=fiberlan-contact"
    admin.goto(settings)
    recipient = admin.get_by_label("Adres e-mail odbiorcy")
    original = recipient.input_value()
    public = browser.new_page(viewport={"width": 390, "height": 844}, reduced_motion="reduce")

    def send(path, address, javascript=True):
        page = public if javascript else browser.new_page(java_script_enabled=False)
        page.goto(base + path)
        token = f"FIBERLAN QA {uuid4().hex[:8]}"
        form = page.locator(".fl-form")
        for field, value in {
            "name": "Klient QA", "email": "customer@example.test", "subject": token,
            "message": "Test wiadomości FIBERLAN.",
        }.items():
            form.locator(f'[name="fl_{field}"]').fill(value)
        form.locator('[name="fl_privacy"]').check()
        form.get_by_role("button").click()
        status = page.locator(".fl-form-status.is-success")
        expect(status).to_be_visible()
        if javascript:
            expect(status).to_be_focused()
        messages = page.request.get(inbox + "/api/v1/messages").json()["messages"]
        received = [mail for mail in messages if token in mail["Subject"]]
        assert len(received) == 1
        assert received[0]["To"][0]["Address"] == address
        mail = page.request.get(inbox + "/api/v1/message/" + received[0]["ID"]).json()
        assert mail["ReplyTo"][0]["Address"] == "customer@example.test"
        assert "Test wiadomości FIBERLAN." in mail["Text"]
        page.reload()
        expect(status).to_have_count(0)
        if not javascript:
            page.close()

    try:
        assert original == "info@fiberlan.pl"
        send("/kontakt/", original)
        recipient.fill("projekty@example.test")
        admin.locator("#submit").click()
        expect(recipient).to_have_value("projekty@example.test")
        send("/en/contact/", "projekty@example.test", javascript=False)
        admin.evaluate("""() => {
            const field = document.getElementById('fl_contact_recipient');
            field.value = 'niepoprawny';
            field.form.noValidate = true;
        }""")
        admin.locator("#submit").click()
        expect(admin.get_by_text("Wpisz poprawny adres e-mail.", exact=False)).to_be_visible()
        expect(recipient).to_have_value("projekty@example.test")
        print("PL and EN delivered to Mailpit with default and changed recipients; invalid settings rejected.")
    finally:
        admin.goto(settings)
        recipient.fill(original)
        admin.locator("#submit").click()
        admin.close()
        public.close()


def verify_public(browser, base):
    for width in (390, 1440):
        page = browser.new_page(viewport={"width": width, "height": 880}, reduced_motion="no-preference")
        for services, projects, alt in (
            ("/uslugi/", "/realizacje/", "Tester okablowania Fluke"),
            ("/en/services/", "/en/projects/", "Fluke Networks Versiv 2 cable tester"),
        ):
            page.goto(base + services)
            photo = page.locator("#lan img").first
            assert alt in photo.get_attribute("alt")
            photo.scroll_into_view_if_needed()
            photo.evaluate("img => img.decode()")
            assert "okablowanie-strukturalne-rack" not in page.content()
            image = photo.bounding_box()
            clip = photo.locator("..").bounding_box()
            assert abs(image["width"] / image["height"] - .75) < .01
            assert clip["y"] <= image["y"] + 455 / 1600 * image["height"]
            assert clip["y"] + clip["height"] >= image["y"] + 1325 / 1600 * image["height"]

            page.goto(base + projects)
            marquee = page.locator(".fl-operator-marquee")
            track = marquee.locator(".fl-logo-track")
            marquee.hover()
            expect(track).to_have_css("animation-iteration-count", "infinite")
            expect(track).to_have_css("animation-play-state", "running")
            assert track.evaluate("""async n => {
                const animation = n.getAnimations()[0];
                const duration = animation.effect.getTiming().duration;
                animation.currentTime = duration - 20;
                await new Promise(resolve => setTimeout(resolve, 120));
                const sets = [...n.children];
                return animation.currentTime > duration && sets.length === 2 &&
                    sets[0].offsetWidth === sets[1].offsetWidth &&
                    sets[0].offsetWidth >= n.parentElement.clientWidth;
            }""")
            toggle = page.locator(".fl-logo-toggle")
            toggle.click()
            expect(track).to_have_css("animation-play-state", "paused")
            toggle.press("Enter")
            expect(track).to_have_css("animation-play-state", "running")
            page.emulate_media(reduced_motion="reduce")
            expect(track).to_have_css("animation-name", "none")
            expect(toggle).to_be_hidden()
            page.emulate_media(reduced_motion="no-preference")
        page.close()
        print(f"{width}px: replacement media PL/EN and continuous logo loop verified.")


if __name__ == "__main__":
    args = argparse.ArgumentParser(description=__doc__)
    args.add_argument("--url", required=True)
    args.add_argument("--inbox", required=True)
    args.add_argument("--password-file", type=Path, required=True)
    options = args.parse_args()
    for url in (options.url, options.inbox):
        if urlsplit(url).hostname not in ("localhost", "127.0.0.1", "::1"):
            args.error("Use an isolated local WordPress and Mailpit.")
    with sync_playwright() as pw:
        browser = pw.chromium.launch(executable_path=shutil.which("chromium"))
        verify_contact(browser, options.url.rstrip("/"), options.inbox.rstrip("/"), options.password_file)
        verify_public(browser, options.url.rstrip("/"))
        browser.close()
