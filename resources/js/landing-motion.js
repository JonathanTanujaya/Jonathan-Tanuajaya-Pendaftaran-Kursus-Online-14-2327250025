import { initCourseMarquee } from './course-marquee';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from 'lenis';
import { animate, hover, inView } from 'motion';
import 'lenis/dist/lenis.css';

gsap.registerPlugin(ScrollTrigger);

export function initLandingMotion() {
    const root = document.querySelector('.kelasin-landing');
    if (!root) return;
    const destroyMarquee = initCourseMarquee(root);
    const media = gsap.matchMedia();
    media.add('(prefers-reduced-motion: no-preference)', () => {
        const lenis = new Lenis({ duration: 1.05, anchors: { offset: -96 } });
        lenis.on('scroll', ScrollTrigger.update);
        const tick = (time) => lenis.raf(time * 1000);
        gsap.ticker.add(tick);
        gsap.ticker.lagSmoothing(0);

        const originals = [];
        root.querySelectorAll('h1, .landing-section-heading h2, .landing-process-intro h2, .landing-feature-copy h2, .landing-final h2').forEach((heading) => {
            originals.push([heading, heading.innerHTML]);
            // Keep line breaks and spaces; expose the heading only once to screen readers.
            const label = heading.innerText;
            heading.setAttribute('aria-label', label);
            const walker = document.createTreeWalker(heading, NodeFilter.SHOW_TEXT);
            const nodes = [];
            while (walker.nextNode()) nodes.push(walker.currentNode);
            nodes.forEach((node) => {
                const fragment = document.createDocumentFragment();
                node.textContent.split(/(\s+)/).forEach((word) => {
                    if (!word.trim()) fragment.append(document.createTextNode(word));
                    else {
                        const span = document.createElement('span');
                        span.className = 'landing-word';
                        span.setAttribute('aria-hidden', 'true');
                        span.textContent = word;
                        fragment.append(span);
                    }
                });
                node.replaceWith(fragment);
            });
            gsap.from(heading.querySelectorAll('.landing-word'), {
                opacity: 0, yPercent: 65, rotationX: -18,
                duration: 0.75, stagger: 0.09, ease: 'power3.out',
                scrollTrigger: { trigger: heading, start: 'top 90%', once: true },
                clearProps: 'transform,opacity',
            });
        });

        const motionAnimations = [];
        const stopReveal = inView(root.querySelectorAll('.landing-highlight, .landing-hero-image, .landing-steps li, .landing-video, .landing-news article, .landing-final-image'), (element) => {
            motionAnimations.push(animate(element, { opacity: [0, 1], y: [24, 0] }, { duration: 0.65, ease: [0.22, 1, 0.36, 1] }));
        }, { margin: '0px 0px -40px 0px' });
        const hoverAnimations = new Map();
        const stopHover = hover(root.querySelectorAll('.landing-button'), (element) => {
            hoverAnimations.get(element)?.stop();
            hoverAnimations.set(element, animate(element, { scale: 1.035 }, { duration: 0.2 }));
            return () => {
                hoverAnimations.get(element)?.stop();
                hoverAnimations.set(element, animate(element, { scale: 1 }, { duration: 0.2 }));
            };
        });
        document.fonts.ready.then(() => ScrollTrigger.refresh());
        return () => {
            gsap.ticker.remove(tick);
            lenis.destroy();
            stopReveal();
            stopHover();
            hoverAnimations.forEach((animation, element) => {
                animation.cancel();
                element.style.removeProperty('transform');
            });
            motionAnimations.forEach((animation) => animation.cancel());
            originals.forEach(([heading, html]) => {
                heading.innerHTML = html;
                heading.removeAttribute('aria-label');
            });
        };
    });
    if (import.meta.hot) import.meta.hot.dispose(() => { media.revert(); destroyMarquee(); });
}
