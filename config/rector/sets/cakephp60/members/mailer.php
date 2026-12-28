<?php
declare(strict_types=1);

return [
    'properties' => [
        'Cake\Mailer\AbstractTransport' => ['_defaultConfig'],
        'Cake\Mailer\Mailer' => ['_dsnClassMap'],
        'Cake\Mailer\Transport\SmtpTransport' => [
            '_socket', '_content', '_lastResponse', '_defaultConfig',
        ],
        'Cake\Mailer\TransportFactory' => ['_dsnClassMap', '_registry'],
    ],
    'methods' => [
        'Cake\Mailer\TransportFactory' => ['_buildTransport'],
        'Cake\Mailer\Transport\MailTransport' => ['_mail'],
        'Cake\Mailer\Transport\SmtpTransport' => [
            '_bufferResponseLines', '_parseAuthType',
            '_auth', '_authPlain', '_authLogin', '_authXoauth2',
            '_prepareFromCmd', '_prepareRcptCmd', '_prepareFromAddress',
            '_prepareRecipientAddresses', '_prepareMessage',
            '_sendRcpt', '_sendData', '_generateSocket', '_smtpSend',
        ],
    ],
    'renames' => [
        'Cake\Mailer\Transport\SmtpTransport' => [
            '_connect' => 'connectSmtp',
            '_disconnect' => 'disconnectSmtp',
        ],
    ],
];
