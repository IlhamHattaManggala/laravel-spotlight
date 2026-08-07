import React, { useState, useEffect, useMemo, useCallback } from 'react';
import { usePage, router } from '@inertiajs/react';
import { SpotlightInput } from './SpotlightInput';
import { SpotlightGroup } from './SpotlightGroup';
import { SpotlightItem } from './SpotlightItem';
import { SpotlightCommandPayload, ModelSearchResult, SpotlightSharedProps } from '../Types/spotlight';

export const SpotlightModal: React.FC = () => {
  const page = usePage();
  const spotlightProps = (page.props as any).spotlight as SpotlightSharedProps | undefined;

  const commands = useMemo(() => spotlightProps?.commands || [], [spotlightProps]);
  const shortcutKey = spotlightProps?.config?.shortcut || 'k';

  const [isOpen, setIsOpen] = useState(false);
  const [query, setQuery] = useState('');
  const [selectedIndex, setSelectedIndex] = useState(0);
  const [asyncResults, setAsyncResults] = useState<ModelSearchResult[]>([]);
  const [isLoading, setIsLoading] = useState(false);

  const modalRef = React.useRef<HTMLDivElement>(null);

  const toggleModal = useCallback(() => setIsOpen((prev) => !prev), []);
  const closeModal = useCallback(() => {
    setIsOpen(false);
    setQuery('');
    setSelectedIndex(0);
  }, []);

  // Global Event Listener for Cmd+K / Ctrl+K and custom 'spotlight:open' / 'spotlight:toggle' events
  useEffect(() => {
    const handleKeyDown = (e: KeyboardEvent) => {
      if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === shortcutKey.toLowerCase()) {
        e.preventDefault();
        toggleModal();
      } else if (e.key === 'Escape' && isOpen) {
        closeModal();
      }
    };

    const handleCustomOpen = () => setIsOpen(true);
    const handleCustomToggle = () => toggleModal();

    window.addEventListener('keydown', handleKeyDown);
    window.addEventListener('spotlight:open', handleCustomOpen);
    window.addEventListener('spotlight:toggle', handleCustomToggle);

    return () => {
      window.removeEventListener('keydown', handleKeyDown);
      window.removeEventListener('spotlight:open', handleCustomOpen);
      window.removeEventListener('spotlight:toggle', handleCustomToggle);
    };
  }, [shortcutKey, isOpen, toggleModal, closeModal]);

  // Keyboard Focus Trapping inside open Modal (WCAG 2.1 AA)
  useEffect(() => {
    if (!isOpen || !modalRef.current) return;

    const modalElement = modalRef.current;
    const focusableElements = modalElement.querySelectorAll<HTMLElement>(
      'input, button, [href], tabIndex, [tabindex]:not([tabindex="-1"])'
    );

    const firstElement = focusableElements[0];
    const lastElement = focusableElements[focusableElements.length - 1];

    const handleTabTrap = (e: KeyboardEvent) => {
      if (e.key !== 'Tab' || focusableElements.length === 0) return;

      if (e.shiftKey) {
        if (document.activeElement === firstElement) {
          e.preventDefault();
          lastElement?.focus();
        }
      } else {
        if (document.activeElement === lastElement) {
          e.preventDefault();
          firstElement?.focus();
        }
      }
    };

    window.addEventListener('keydown', handleTabTrap);
    return () => window.removeEventListener('keydown', handleTabTrap);
  }, [isOpen]);

  // Client Search Filter
  const filteredCommands = useMemo(() => {
    if (!query.trim()) return commands;
    const term = query.toLowerCase().trim();
    return commands.filter((cmd) => {
      if (cmd.title.toLowerCase().includes(term)) return true;
      if (cmd.description && cmd.description.toLowerCase().includes(term)) return true;
      if (cmd.keywords && cmd.keywords.some((k) => k.toLowerCase().includes(term))) return true;
      return false;
    });
  }, [commands, query]);

  // Debounced Async Server Model Search
  useEffect(() => {
    if (!query.trim()) {
      setAsyncResults([]);
      setIsLoading(false);
      return;
    }

    setIsLoading(true);
    const timer = setTimeout(() => {
      fetch('/spotlight/query', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': (document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement)?.content || '',
        },
        body: JSON.stringify({ query }),
      })
        .then((res) => res.json())
        .then((data) => {
          setAsyncResults(data.results || []);
          setIsLoading(false);
        })
        .catch(() => {
          setIsLoading(false);
        });
    }, 150);

    return () => clearTimeout(timer);
  }, [query]);

  // Grouped Results
  const groupedItems = useMemo(() => {
    const map: Record<string, Array<SpotlightCommandPayload | ModelSearchResult>> = {};

    filteredCommands.forEach((cmd) => {
      const group = cmd.group || 'Navigation';
      if (!map[group]) map[group] = [];
      map[group].push(cmd);
    });

    asyncResults.forEach((res) => {
      const group = res.group || 'Database';
      if (!map[group]) map[group] = [];
      map[group].push(res);
    });

    return map;
  }, [filteredCommands, asyncResults]);

  // Flattened List for Keyboard Arrow Selection
  const flatItems = useMemo(() => {
    const list: Array<SpotlightCommandPayload | ModelSearchResult> = [];
    Object.values(groupedItems).forEach((items) => {
      list.push(...items);
    });
    return list;
  }, [groupedItems]);

  const handleSelect = (item: SpotlightCommandPayload | ModelSearchResult) => {
    closeModal();
    if ('url' in item && item.url) {
      router.visit(item.url);
    } else if ('id' in item) {
      router.post(
        `/spotlight/execute/${item.id}`,
        {},
        {
          preserveState: true,
          preserveScroll: true,
        }
      );
    }
  };

  const handleKeyDown = (e: React.KeyboardEvent<HTMLInputElement>) => {
    if (flatItems.length === 0) return;

    if (e.key === 'ArrowDown') {
      e.preventDefault();
      setSelectedIndex((prev) => (prev + 1) % flatItems.length);
    } else if (e.key === 'ArrowUp') {
      e.preventDefault();
      setSelectedIndex((prev) => (prev - 1 + flatItems.length) % flatItems.length);
    } else if (e.key === 'Enter') {
      e.preventDefault();
      const selected = flatItems[selectedIndex];
      if (selected) handleSelect(selected);
    }
  };

  if (!isOpen) return null;

  return (
    <div className="fixed inset-0 z-50 overflow-y-auto p-4 sm:p-6 md:p-20">
      {/* Backdrop Blur */}
      <div className="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity" onClick={closeModal} />

      {/* Modal Dialog */}
      <div
        ref={modalRef}
        className="relative mx-auto max-w-xl transform rounded-xl bg-white dark:bg-gray-900 shadow-2xl ring-1 ring-black/5 dark:ring-white/10 transition-all overflow-hidden"
      >
        <SpotlightInput value={query} onChange={setQuery} onKeyDown={handleKeyDown} />

        <div className="max-h-96 overflow-y-auto p-2 scrollbar-thin">
          {isLoading && (
            <div className="px-4 py-3 text-xs font-medium text-gray-400 dark:text-gray-500 animate-pulse">
              Searching database...
            </div>
          )}

          {flatItems.length === 0 && !isLoading ? (
            <div className="px-4 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
              No results found for <span className="font-semibold text-gray-700 dark:text-gray-300">"{query}"</span>
            </div>
          ) : (
            letIndexTracker(groupedItems, selectedIndex, handleSelect, setSelectedIndex)
          )}
        </div>
      </div>
    </div>
  );
};

function letIndexTracker(
  groupedItems: Record<string, Array<SpotlightCommandPayload | ModelSearchResult>>,
  selectedIndex: number,
  onSelect: (item: SpotlightCommandPayload | ModelSearchResult) => void,
  onHoverIndex: (idx: number) => void
) {
  let currentIndex = 0;

  return Object.entries(groupedItems).map(([groupTitle, items]) => (
    <SpotlightGroup key={groupTitle} title={groupTitle}>
      {items.map((item) => {
        const itemIdx = currentIndex++;
        const isSelected = itemIdx === selectedIndex;

        return (
          <SpotlightItem
            key={item.id}
            title={item.title}
            description={'description' in item ? item.description : null}
            subtitle={'subtitle' in item ? item.subtitle : null}
            avatar={'avatar' in item ? item.avatar : null}
            isSelected={isSelected}
            onClick={() => onSelect(item)}
            onMouseEnter={() => onHoverIndex(itemIdx)}
          />
        );
      })}
    </SpotlightGroup>
  ));
}
