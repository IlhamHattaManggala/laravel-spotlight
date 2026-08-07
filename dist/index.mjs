import { jsxs as p, jsx as s } from "react/jsx-runtime";
import $, { useMemo as v, useState as m, useCallback as x, useEffect as N } from "react";
import { usePage as q, router as M } from "@inertiajs/react";
const A = ({
  value: c,
  onChange: n,
  placeholder: i = "Type a command or search...",
  onKeyDown: d
}) => /* @__PURE__ */ p("div", { className: "relative flex items-center border-b border-gray-200 dark:border-gray-800 px-4 py-3", children: [
  /* @__PURE__ */ s(
    "svg",
    {
      className: "w-5 h-5 text-gray-400 dark:text-gray-500 mr-3 shrink-0",
      fill: "none",
      stroke: "currentColor",
      viewBox: "0 0 24 24",
      children: /* @__PURE__ */ s(
        "path",
        {
          strokeLinecap: "round",
          strokeLinejoin: "round",
          strokeWidth: 2,
          d: "M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
        }
      )
    }
  ),
  /* @__PURE__ */ s(
    "input",
    {
      type: "text",
      className: "w-full bg-transparent text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 text-base focus:outline-none border-none focus:ring-0 p-0",
      value: c,
      onChange: (l) => n(l.target.value),
      placeholder: i,
      onKeyDown: d,
      autoFocus: !0
    }
  ),
  /* @__PURE__ */ s("kbd", { className: "hidden sm:inline-block text-xs font-semibold text-gray-400 dark:text-gray-500 bg-gray-100 dark:bg-gray-800 px-2 py-0.5 rounded border border-gray-200 dark:border-gray-700", children: "ESC" })
] }), z = ({ title: c, children: n }) => /* @__PURE__ */ p("div", { className: "mb-2 last:mb-0", children: [
  /* @__PURE__ */ s("div", { className: "px-3 py-1.5 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider", children: c }),
  /* @__PURE__ */ s("div", { className: "space-y-0.5", children: n })
] }), B = ({
  title: c,
  description: n,
  subtitle: i,
  avatar: d,
  isSelected: l,
  onClick: u,
  onMouseEnter: a
}) => /* @__PURE__ */ p(
  "div",
  {
    onClick: u,
    onMouseEnter: a,
    className: `group flex items-center justify-between px-3 py-2.5 rounded-lg cursor-pointer transition-colors duration-150 ${l ? "bg-blue-600 text-white dark:bg-blue-600 dark:text-white" : "text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-800"}`,
    children: [
      /* @__PURE__ */ p("div", { className: "flex items-center space-x-3 min-w-0", children: [
        d ? /* @__PURE__ */ s("img", { src: d, alt: c, className: "w-6 h-6 rounded-full object-cover shrink-0" }) : /* @__PURE__ */ s(
          "svg",
          {
            className: `w-5 h-5 shrink-0 ${l ? "text-white" : "text-gray-400 dark:text-gray-500"}`,
            fill: "none",
            stroke: "currentColor",
            viewBox: "0 0 24 24",
            children: /* @__PURE__ */ s("path", { strokeLinecap: "round", strokeLinejoin: "round", strokeWidth: 2, d: "M13 10V3L4 14h7v7l9-11h-7z" })
          }
        ),
        /* @__PURE__ */ p("div", { className: "truncate", children: [
          /* @__PURE__ */ s("div", { className: "text-sm font-medium leading-none truncate", children: c }),
          (n || i) && /* @__PURE__ */ s(
            "div",
            {
              className: `text-xs mt-1 truncate ${l ? "text-blue-100" : "text-gray-500 dark:text-gray-400"}`,
              children: n || i
            }
          )
        ] })
      ] }),
      /* @__PURE__ */ s("div", { className: "flex items-center space-x-1 shrink-0 ml-2", children: /* @__PURE__ */ s(
        "kbd",
        {
          className: `text-[10px] font-semibold px-1.5 py-0.5 rounded border ${l ? "bg-blue-700 text-blue-100 border-blue-500" : "bg-gray-100 dark:bg-gray-800 text-gray-400 dark:text-gray-500 border-gray-200 dark:border-gray-700"}`,
          children: "↵ Enter"
        }
      ) })
    ]
  }
), Q = () => {
  var O;
  const n = q().props.spotlight, i = v(() => (n == null ? void 0 : n.commands) || [], [n]), d = ((O = n == null ? void 0 : n.config) == null ? void 0 : O.shortcut) || "k", [l, u] = m(!1), [a, o] = m(""), [y, f] = m(0), [S, D] = m([]), [I, k] = m(!1), L = $.useRef(null), E = x(() => u((e) => !e), []), b = x(() => {
    u(!1), o(""), f(0);
  }, []);
  N(() => {
    const e = (g) => {
      (g.metaKey || g.ctrlKey) && g.key.toLowerCase() === d.toLowerCase() ? (g.preventDefault(), E()) : g.key === "Escape" && l && b();
    }, t = () => u(!0), r = () => E();
    return window.addEventListener("keydown", e), window.addEventListener("spotlight:open", t), window.addEventListener("spotlight:toggle", r), () => {
      window.removeEventListener("keydown", e), window.removeEventListener("spotlight:open", t), window.removeEventListener("spotlight:toggle", r);
    };
  }, [d, l, E, b]), N(() => {
    if (!l || !L.current) return;
    const t = L.current.querySelectorAll(
      'input, button, [href], tabIndex, [tabindex]:not([tabindex="-1"])'
    ), r = t[0], g = t[t.length - 1], T = (w) => {
      w.key !== "Tab" || t.length === 0 || (w.shiftKey ? document.activeElement === r && (w.preventDefault(), g == null || g.focus()) : document.activeElement === g && (w.preventDefault(), r == null || r.focus()));
    };
    return window.addEventListener("keydown", T), () => window.removeEventListener("keydown", T);
  }, [l]);
  const j = v(() => {
    if (!a.trim()) return i;
    const e = a.toLowerCase().trim();
    return i.filter((t) => !!(t.title.toLowerCase().includes(e) || t.description && t.description.toLowerCase().includes(e) || t.keywords && t.keywords.some((r) => r.toLowerCase().includes(e))));
  }, [i, a]);
  N(() => {
    if (!a.trim()) {
      D([]), k(!1);
      return;
    }
    k(!0);
    const e = setTimeout(() => {
      var t;
      fetch("/spotlight/query", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          "X-CSRF-TOKEN": ((t = document.querySelector('meta[name="csrf-token"]')) == null ? void 0 : t.content) || ""
        },
        body: JSON.stringify({ query: a })
      }).then((r) => r.json()).then((r) => {
        D(r.results || []), k(!1);
      }).catch(() => {
        k(!1);
      });
    }, 150);
    return () => clearTimeout(e);
  }, [a]);
  const C = v(() => {
    const e = {};
    return j.forEach((t) => {
      const r = t.group || "Navigation";
      e[r] || (e[r] = []), e[r].push(t);
    }), S.forEach((t) => {
      const r = t.group || "Database";
      e[r] || (e[r] = []), e[r].push(t);
    }), e;
  }, [j, S]), h = v(() => {
    const e = [];
    return Object.values(C).forEach((t) => {
      e.push(...t);
    }), e;
  }, [C]), K = (e) => {
    b(), "url" in e && e.url ? M.visit(e.url) : "id" in e && M.post(
      `/spotlight/execute/${e.id}`,
      {},
      {
        preserveState: !0,
        preserveScroll: !0
      }
    );
  }, R = (e) => {
    if (h.length !== 0) {
      if (e.key === "ArrowDown")
        e.preventDefault(), f((t) => (t + 1) % h.length);
      else if (e.key === "ArrowUp")
        e.preventDefault(), f((t) => (t - 1 + h.length) % h.length);
      else if (e.key === "Enter") {
        e.preventDefault();
        const t = h[y];
        t && K(t);
      }
    }
  };
  return l ? /* @__PURE__ */ p("div", { className: "fixed inset-0 z-50 overflow-y-auto p-4 sm:p-6 md:p-20", children: [
    /* @__PURE__ */ s("div", { className: "fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity", onClick: b }),
    /* @__PURE__ */ p(
      "div",
      {
        ref: L,
        className: "relative mx-auto max-w-xl transform rounded-xl bg-white dark:bg-gray-900 shadow-2xl ring-1 ring-black/5 dark:ring-white/10 transition-all overflow-hidden",
        children: [
          /* @__PURE__ */ s(A, { value: a, onChange: o, onKeyDown: R }),
          /* @__PURE__ */ p("div", { className: "max-h-96 overflow-y-auto p-2 scrollbar-thin", children: [
            I && /* @__PURE__ */ s("div", { className: "px-4 py-3 text-xs font-medium text-gray-400 dark:text-gray-500 animate-pulse", children: "Searching database..." }),
            h.length === 0 && !I ? /* @__PURE__ */ p("div", { className: "px-4 py-8 text-center text-sm text-gray-500 dark:text-gray-400", children: [
              "No results found for ",
              /* @__PURE__ */ p("span", { className: "font-semibold text-gray-700 dark:text-gray-300", children: [
                '"',
                a,
                '"'
              ] })
            ] }) : F(C, y, K, f)
          ] })
        ]
      }
    )
  ] }) : null;
};
function F(c, n, i, d) {
  let l = 0;
  return Object.entries(c).map(([u, a]) => /* @__PURE__ */ s(z, { title: u, children: a.map((o) => {
    const y = l++, f = y === n;
    return /* @__PURE__ */ s(
      B,
      {
        title: o.title,
        description: "description" in o ? o.description : null,
        subtitle: "subtitle" in o ? o.subtitle : null,
        avatar: "avatar" in o ? o.avatar : null,
        isSelected: f,
        onClick: () => i(o),
        onMouseEnter: () => d(y)
      },
      o.id
    );
  }) }, u));
}
function U(c = "k") {
  const [n, i] = m(!1), d = x(() => i((a) => !a), []), l = x(() => i(!0), []), u = x(() => i(!1), []);
  return N(() => {
    const a = (o) => {
      (o.metaKey || o.ctrlKey) && o.key.toLowerCase() === c.toLowerCase() ? (o.preventDefault(), d()) : o.key === "Escape" && n && u();
    };
    return window.addEventListener("keydown", a), () => window.removeEventListener("keydown", a);
  }, [c, n, d, u]), {
    isOpen: n,
    toggle: d,
    open: l,
    close: u
  };
}
export {
  z as SpotlightGroup,
  A as SpotlightInput,
  B as SpotlightItem,
  Q as SpotlightModal,
  U as useSpotlight
};
