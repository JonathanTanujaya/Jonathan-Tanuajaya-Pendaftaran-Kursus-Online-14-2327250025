// Auto-scroll marquee only — no drag, no pause button.
export function initCourseMarquee(root) {
    const carousel = root.querySelector('[data-course-carousel]');
    if (!carousel) return () => {};
    const stage = carousel.querySelector('.landing-carousel-stage');
    const track = carousel.querySelector('.landing-marquee-track');
    const original = track.querySelector('.landing-courses');
    const reduced = matchMedia('(prefers-reduced-motion: reduce)');
    const events = new AbortController();
    const options = { signal: events.signal };
    let cycle = 0, base = 0, frame = 0, previous = 0;
    let visible = true, destroyed = false;
    let width = 0, position = 0;
    const clones = [];
    const modulo = (value, length) => ((value % length) + length) % length;

    function normalize() {
        if (!cycle || reduced.matches) return;
        stage.scrollLeft = base + modulo(stage.scrollLeft - base, cycle);
    }
    function rebuild() {
        const fraction = cycle ? modulo(stage.scrollLeft - base, cycle) / cycle : 0;
        clones.splice(0).forEach((clone) => clone.remove());
        stage.classList.toggle('is-static', reduced.matches);
        cycle = original.getBoundingClientRect().width;
        base = 0;
        if (!cycle || reduced.matches || !original.querySelector('.landing-course')) {
            stage.scrollLeft = 0;
            return;
        }
        const copies = Math.ceil(stage.clientWidth / cycle) + 1;
        for (let i = 0; i < copies * 2; i++) {
            const clone = original.cloneNode(true);
            clone.removeAttribute('id');
            clone.setAttribute('aria-hidden', 'true');
            clone.querySelectorAll('[id]').forEach((el) => el.removeAttribute('id'));
            clone.querySelectorAll('a, button, input, select, textarea, [tabindex]').forEach((el) => el.setAttribute('tabindex', '-1'));
            if (i < copies) track.insertBefore(clone, original);
            else track.append(clone);
            clones.push(clone);
        }
        base = copies * cycle;
        position = base + fraction * cycle;
        stage.scrollLeft = position;
        previous = 0;
    }
    function tick(now) {
        const elapsed = previous ? Math.min((now - previous) / 1000, 0.05) : 0;
        previous = now;
        if (!reduced.matches && visible && !document.hidden && cycle) {
            position = base + modulo(position - base + 40 * elapsed, cycle);
            stage.scrollLeft = position;
        }
        frame = requestAnimationFrame(tick);
    }

    // Prevent any native scroll/drag on the stage
    stage.addEventListener('wheel', (e) => e.preventDefault(), { signal: events.signal, passive: false });
    stage.addEventListener('touchstart', (e) => e.preventDefault(), { signal: events.signal, passive: false });
    stage.addEventListener('dragstart', (e) => e.preventDefault(), options);

    reduced.addEventListener('change', rebuild, options);
    const resize = new ResizeObserver(() => {
        const next = stage.clientWidth;
        if (next !== width) { width = next; rebuild(); }
    });
    resize.observe(stage);
    const intersection = new IntersectionObserver(([entry]) => { visible = entry.isIntersecting; previous = 0; });
    intersection.observe(stage);
    document.fonts.ready.then(() => { if (!destroyed) rebuild(); });
    rebuild();
    frame = requestAnimationFrame(tick);
    return () => {
        destroyed = true;
        cancelAnimationFrame(frame);
        events.abort();
        resize.disconnect();
        intersection.disconnect();
        clones.forEach((clone) => clone.remove());
        stage.classList.remove('is-static');
        stage.scrollLeft = 0;
    };
}
