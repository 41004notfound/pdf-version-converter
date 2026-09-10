<?php

declare(strict_types=1);

/*
 * This file is part of the PDF Version Converter.
 *
 * (c) Thiago Rodrigues <xthiago@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Xthiago\PDFVersionConverter\Converter;

use Symfony\Component\Filesystem\Filesystem;

/**
 * Converter that uses ghostscript to change PDF version.
 *
 * @author Thiago Rodrigues <xthiago@gmail.com>
 */
class GhostscriptConverter implements ConverterInterface
{
    /**
     * Directory where temporary files are stored.
     */
    protected string $tmp;

    public function __construct(protected GhostscriptConverterCommand $command, protected Filesystem $fs, ?string $tmp = null)
    {
        $this->tmp = $tmp ?: sys_get_temp_dir();
    }

    /**
     * Generates a unique absolute path for tmp file.
     */
    protected function generateAbsolutePathOfTmpFile(): string
    {
        return $this->tmp . '/' . uniqid('pdf_version_changer_') . '.pdf';
    }

    public function convert(string $file, string $newVersion): void
    {
        $tmpFile = $this->generateAbsolutePathOfTmpFile();

        $this->command->run($file, $tmpFile, $newVersion);

        if (!$this->fs->exists($tmpFile)) {
            throw new \RuntimeException("The generated file '{$tmpFile}' was not found.");
        }

        $this->fs->copy($tmpFile, $file, true);
    }
}
