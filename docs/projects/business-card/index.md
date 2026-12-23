# Business Card

This electronic business card is built around a small microcontroller and a USB-C connector. The board displays a name, role, and QR code, but it also has an interactive side: users can connect it to a computer, open a serial terminal, and type commands.

![](./images/IMG_8632.webp)

## How it works

The card presents itself to the computer as a USB CDC serial device. Once a terminal session is open, it displays a welcome message and a command prompt. Users can read a short introduction, get contact details, or explore the available commands.

```bash
Welcome to Anton Sukhachev's Digital Business Card

Software Engineer

Use command 'help' to see available commands.
anton@host:~$
```

The interface looks like a small shell, but the commands are handled directly by the microcontroller. The text is stored on the card, so reading it does not require an internet connection.

<iframe class="rounded" src="https://www.youtube.com/embed/6Vg-TSrJiLk" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
<br>

## First prototypes

The first two prototypes were made to check that the circuit worked. The third prototype used the completed board design to check the details and make small refinements before producing the finished card.

![](./images/IMG_8625.webp)

Assembly also proved challenging: soldering the USB-C connector with a regular soldering iron was quite difficult.

## Schematic and board design

The card uses a `CH32X035F7P6` microcontroller to handle USB communication and the command interface. Its built-in USB interface connects directly to the USB data lines, so the circuit does not need a separate USB-to-serial bridge.

The card is powered by the USB port's 5V supply. Two 5.1k resistors connect the USB-C CC pins to ground, identifying the card as a device that receives power. The `USBLC6-2SC6` protects the USB data lines against electrostatic discharge, while the capacitors help stabilize the supply voltage.

The `PWR LED` indicates that power is present, and the `I/O LED` flashes during USB activity. Firmware is loaded over USB using `wchisp`.

![](./images/scheme.webp)

The board combines the electronics with the visual layout of a business card. The components occupy the upper part, while the lower part contains Anton's name, role, and QR code. The printed `whoami` command connects the board's design with its terminal interface.

![](./images/pcb.webp)
![](./images/pcb-render.webp)

## Connecting to the card

The following example shows how to connect to the card from macOS. First, the card is connected to the computer with a USB data cable, and its serial port is located with:

```bash
ls /dev/cu.usbmodem*
```

The port is opened with `screen`, using the device name returned by the previous command:

```bash
screen /dev/cu.usbmodem1101 115200
```

The `screen` session is closed by pressing `Ctrl+A`, then `K`, and confirming with `y`.

<div id="demo"></div>
<script>AsciinemaPlayer.create('./images/demo.cast', document.getElementById('demo'));</script>
<br>

### Available commands

```bash
anton@host:~$ help
help       Show available commands
info       Show chip, firmware version and documentation
whoami     Show current user
motd       Show welcome message
about      About current user
contact    User contacts
uptime     Time since device boot
clear      Clear the screen
echo       Print text
config     set FIELD TEXT | save
```

### Updating the text

```bash
anton@host:~$ config set whoami anton
Updated in RAM; run 'config save' to persist.

anton@host:~$ config set motd "Welcome to Anton Sukhachev's Digital Business Card\n\r\n\rSoftware Engineer\n\r\n\rUse command 'help' to see available commands.\n\r"
Updated in RAM; run 'config save' to persist.

anton@host:~$ config set about "I'm a Software Engineer with extensive experience in web development, primarily using PHP.\n\rProven expertise in developing and maintaining scalable systems, including CDN services and streaming platforms.\n\rPassionate about sharing knowledge through blog posts and technical talks.\n\rExperienced in leading backend development projects, with a focus on optimizing processes and tools.\n\r"
Updated in RAM; run 'config save' to persist.

anton@host:~$ config set contact "Anton Sukhachev\n\rmrsuh.com\n\rmrsuh6@gmail.com\n\r"
Updated in RAM; run 'config save' to persist.

anton@host:~$ config save
Saved to flash.
```

The `\n` and `\r` sequences insert line breaks and carriage returns. Changes take effect in memory first; `config save` stores them in flash so they remain after the card is unplugged. This allows the text to be updated without rebuilding the firmware.

## Result

The finished card combines printed contact information with a small interactive introduction. Someone can scan the QR code or plug it into a computer and explore it through a terminal.
