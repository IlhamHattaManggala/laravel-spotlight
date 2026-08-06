import React from 'react';

interface SpotlightGroupProps {
  title: string;
  children: React.ReactNode;
}

export const SpotlightGroup: React.FC<SpotlightGroupProps> = ({ title, children }) => {
  return (
    <div className="mb-2 last:mb-0">
      <div className="px-3 py-1.5 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
        {title}
      </div>
      <div className="space-y-0.5">{children}</div>
    </div>
  );
};
