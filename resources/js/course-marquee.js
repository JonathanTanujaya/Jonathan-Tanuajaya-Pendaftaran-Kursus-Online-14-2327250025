// Horizontal drag shares the area with normal vertical page scrolling.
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
    let pointer = null, suppressClick = false;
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
        if (!reduced.matches && visible && !document.hidden && cycle && !pointer) {
            position = base + modulo(position - base + 40 * elapsed, cycle);
            stage.scrollLeft = position;
        } else {
            position = stage.scrollLeft;
        }
        frame = requestAnimationFrame(tick);
    }

    // Do not cancel wheel or touchstart: vertical scrolling belongs to the page.
    stage.addEventListener('pointerdown', (event) => {
        if (!event.isPrimary || event.button !== 0 || (reduced.matches && event.pointerType === 'touch')) return;
        suppressClick = false;
        pointer = { id: event.pointerId, x: event.clientX, y: event.clientY, lastX: event.clientX, dragging: false };
    }, options);
    stage.addEventListener('pointermove', (event) => {
        if (!pointer || pointer.id !== event.pointerId) return;
        if (event.pointerType === 'mouse' && (event.buttons & 1) === 0) {
            endDrag(event);
            return;
        }
        const dx = event.clientX - pointer.x;
        const dy = event.clientY - pointer.y;
        if (!pointer.dragging) {
            if (Math.abs(dx) < 6 || Math.abs(dx) <= Math.abs(dy)) return;
            pointer.dragging = true;
            stage.setPointerCapture(event.pointerId);
            stage.classList.add('is-dragging');
        }
        event.preventDefault();
        stage.scrollLeft -= event.clientX - pointer.lastX;
        pointer.lastX = event.clientX;
        normalize();
        position = stage.scrollLeft;
    }, options);
    function endDrag(event) {
        if (!pointer || event.pointerId !== pointer.id) return;
        const id = pointer.id;
        suppressClick = pointer.dragging;
        pointer = null;
        if (stage.hasPointerCapture(id)) stage.releasePointerCapture(id);
        stage.classList.remove('is-dragging');
        position = stage.scrollLeft;
        previous = 0;
    }
    window.addEventListener('pointerup', endDrag, options);
    window.addEventListener('blur', () => {
        if (pointer) endDrag({ pointerId: pointer.id });
    }, options);
    window.addEventListener('pointercancel', endDrag, options);
    stage.addEventListener('lostpointercapture', endDrag, options);
    stage.addEventListener('dragstart', (event) => event.preventDefault(), options);
    stage.addEventListener('click', (event) => {
        if (!suppressClick || event.detail === 0) return;
        event.preventDefault();
        event.stopPropagation();
        suppressClick = false;
    }, { ...options, capture: true });
    stage.addEventListener('keydown', (event) => {
        if (event.target !== stage || !['ArrowLeft', 'ArrowRight'].includes(event.key)) return;
        event.preventDefault();
        stage.scrollLeft += event.key === 'ArrowRight' ? 160 : -160;
        normalize();
        position = stage.scrollLeft;
    }, options);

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
        stage.classList.remove('is-static', 'is-dragging');
        stage.scrollLeft = 0;
    };
}
