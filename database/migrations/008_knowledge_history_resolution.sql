-- Include resolutions recorded in complaint history so older resolved cases can
-- participate in future rule-based recommendations. Safe to re-run.
USE icars;

CREATE OR REPLACE VIEW complaint_resolution_knowledge AS
SELECT c.id AS complaint_id, c.complaint_no, c.category_id, cat.name AS category,
       c.priority_id, p.name AS priority, c.title, c.description,
       COALESCE(NULLIF(c.resolution_details, ''),
           (SELECT NULLIF(TRIM(h.note), '')
              FROM complaint_history h
              LEFT JOIN complaint_statuses rs ON rs.id = h.to_status_id
             WHERE h.complaint_id = c.id
               AND (h.event_type = 'resolution_recorded' OR rs.name = 'Resolved')
               AND NULLIF(TRIM(h.note), '') IS NOT NULL
             ORDER BY h.created_at DESC, h.id DESC LIMIT 1)) AS resolution,
       c.created_at, c.resolved_at,
       TIMESTAMPDIFF(SECOND, c.created_at, c.resolved_at) AS resolution_seconds,
       f.rating, f.feedback
  FROM complaints c
  JOIN complaint_statuses s ON s.id = c.status_id AND s.name IN ('Resolved', 'Closed')
  LEFT JOIN complaint_categories cat ON cat.id = c.category_id
  LEFT JOIN complaint_levels p ON p.id = c.priority_id
  LEFT JOIN complaint_feedback f ON f.complaint_id = c.id
 WHERE c.resolved_at IS NOT NULL;
