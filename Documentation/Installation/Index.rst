.. include:: ../Includes.txt

.. _installation:


Installation
============

The only way to install this extension is by using `Composer <https://getcomposer.org/>`__.
In your Composer based TYPO3 project root, just run:

.. code-block:: bash

   composer require mfc/oauth2

Afterwards update the database schema and run the upgrade wizard ``mfcOauth2MigrateIdentifiers``, see
:ref:`identities-update`. This is required when you update from a version before the introduction of multiple
identities, otherwise nobody can log in with OAuth2.
