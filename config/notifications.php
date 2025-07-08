<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Notification Types by Role
    |--------------------------------------------------------------------------
    */

    'types' => [

        // ========================
        // Publisher Admin Notifications
        // ========================
        'credential_issued' => [
            'title' => 'Credential Issued',
            'roles' => ['publisher_admin'],
            'description' => 'Fired when a credential is successfully issued or fails.',
        ],

        'bulk_task_completed' => [
            'title' => 'Bulk Task Completed',
            'roles' => ['publisher_admin'],
            'description' => 'Triggered when a scheduled/bulk issuance task completes.',
        ],

        'draft_approval_required' => [
            'title' => 'Approval Required',
            'roles' => ['publisher_admin'],
            'description' => 'Triggered when a draft or queued item needs admin review.',
        ],

        // ========================
        // Student Notifications
        // ========================
        'document_issued' => [
            'title' => 'New Document Issued',
            'roles' => ['student'],
            'description' => 'Sent when a new credential or document is issued to the student.',
        ],

        'document_viewed' => [
            'title' => 'Document Viewed',
            'roles' => ['student'],
            'description' => 'Triggered when a third party views a shared credential.',
        ],

        'request_status_updated' => [
            'title' => 'Request Approved/Rejected',
            'roles' => ['student'],
            'description' => 'Sent when a student’s document request is approved or rejected.',
        ],
    ],

];
