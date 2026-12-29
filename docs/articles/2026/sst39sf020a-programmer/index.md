# SST39SF020A Programmer

![The assembled programmer with an SST39SF020A in its ZIF socket](./images/IMG_8700.webp)

To build a Z80 computer, I needed a way to program its ROM. I chose an `SST39SF020A` flash memory chip and built a programmer around an Arduino Uno. A Python script on the computer sends commands over a serial connection, and the Arduino handles the memory's address, data, and control signals.

## Memory chip

The `SST39SF020A` is electrically erasable and programmable flash memory. It has a capacity of 2 Mbit, organized as 256K locations of one byte each. That means 18 address lines, `A0` through `A17`, and eight bidirectional data lines, `DQ0` through `DQ7`.

The chip operates from a 4.5–5.5 V supply and does not require an external programming voltage. The details are in the [SST39SF010A/SST39SF020A/SST39SF040 datasheet](https://ww1.microchip.com/downloads/en/DeviceDoc/20005022C.pdf).

![Pin assignments for the 32-pin DIP package](./images/chip-pins.webp)

Three control signals determine what happens on the bus:

| Signal | Purpose |
| --- | --- |
| `CE#` | Chip enable |
| `OE#` | Output enable |
| `WE#` | Write enable |

![Operation modes and control-signal levels from the datasheet](./images/opertaion-modes.webp)

![Read-cycle timing diagram from the datasheet](./images/read-cycle-timing.webp)

Writing requires more than placing a byte on the bus and pulsing `WE#`. The chip expects a sequence of writes to specific addresses. For example, programming one byte starts with `0xAA` at `0x5555`, then `0x55` at `0x2AAA`, and `0xA0` at `0x5555`.

![Command sequences for programming, erasing, and reading the chip identification](./images/software-command-sequence.webp)

## Connecting the chip to an Arduino Uno

The chip requires 18 address lines, eight data lines, and three control lines. To connect it to an Arduino Uno, I used three `74HC595` shift registers.
Together, they provide 24 outputs controlled through three Arduino pins: serial data, clock, and latch.

![The Arduino, shift-register board, and socket board separated](./images/IMG_6583.webp)

The physical wiring does not follow a simple numerical order. Rather than assuming that successive shift-register outputs connect to successive address bits, the firmware stores that relationship in an `ADDR_BITS` array. The control signals have their own output-bit assignments.

![The assembled programmer beside handwritten notes showing the memory connections](./images/IMG_3179.webp)

## Building the boards

The early setup had the shift-register board connected to a breadboard with loose wires. It gave me access to the signals while I worked on the connections and firmware.

![An early setup with the shift-register board and a breadboard](./images/IMG_2787.webp)

For the memory socket, I used a separate perforated board. The ZIF socket lets me insert and remove the chip with a lever instead of repeatedly pulling it out of an ordinary DIP socket.

![Wiring the board with the ZIF socket](./images/IMG_2905.webp)

The finished boards stack above the Arduino. The intermediate board holds the three shift registers and their wiring, while the top board carries the memory socket and the two LEDs.

![The three shift registers and their connections](./images/IMG_6585.webp)

![The underside of the shift-register board](./images/IMG_6587.webp)

![The completed socket board](./images/IMG_6589.webp)

![The underside of the socket board](./images/IMG_6591.webp)

## Debugging the signals with an LED board

Debugging the I/O connections was one of the difficult parts of this build. To make this easier, I made a dedicated PCB with LEDs so I could see the signal states.

![](./images/IMG_8713.webp)

The firmware includes diagnostic commands for testing the outputs individually.

```text
python3 bin/programmer.py --port /dev/cu.usbserial-10 --baudrate 115200 --command test-addr-pins
python3 bin/programmer.py --port /dev/cu.usbserial-10 --baudrate 115200 --command test-data-pins
```

This provides a way to check the connections one signal at a time and compare the physical outputs with the mapping in the firmware.

<iframe class="rounded" src="https://www.youtube.com/embed/XFxjSet1QSI" title="SST39SF020A Programmer Test" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>

*Testing the programmer outputs.*

## Firmware and the Python interface

The software has two parts: `main.cpp` runs on the Arduino, and `bin/programmer.py` runs on the computer. The serial connection uses 115200 baud.

```bash
python3 bin/programmer.py --port /dev/cu.usbserial-10 --baudrate 115200 --command info

Version: v1.51
Chip: SST39SF020A
Size: 256KB
Sector Size: 4KB
Manufacturer ID: 0xBF
Device ID: 0xB6
```

<iframe class="rounded" src="https://www.youtube.com/embed/z3n4HCjscU8" title="SST39SF020A Programmer" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>

*The assembled programmer connected to the computer during a terminal session.*

Erasing a sector
```bash
python3 bin/programmer.py --port /dev/cu.usbserial-10 --baudrate 115200 --command erase --address 0x0000
```

Writing the test file
```bash
python3 bin/programmer.py --port /dev/cu.usbserial-10 --baudrate 115200 --command write --file test.txt --address 0x0000
```

Reading the data back
```bash
python3 bin/programmer.py --port /dev/cu.usbserial-10 --baudrate 115200 --command read --address 0x0000 --size 0x260

0x0000  4C6F 7265 6D20 4970 7375 6D20 6973 2073 696D 706C 7920 6475 6D6D 7920 7465 7874                
0x0020  206F 6620 7468 6520 7072 696E 7469 6E67 2061 6E64 2074 7970 6573 6574 7469 6E67                
0x0040  2069 6E64 7573 7472 792E 200A 4C6F 7265 6D20 4970 7375 6D20 6861 7320 6265 656E                
0x0060  2074 6865 2069 6E64 7573 7472 7927 7320 7374 616E 6461 7264 2064 756D 6D79 2074                
0x0080  6578 7420 6576 6572 2073 696E 6365 2074 6865 2031 3530 3073 2C20 7768 656E 2061                
0x00A0  6E20 756E 6B6E 6F77 6E20 7072 696E 7465 7220 746F 6F6B 2061 2067 616C 6C65 7920                
0x00C0  6F66 2074 7970 6520 616E 6420 7363 7261 6D62 6C65 6420 6974 2074 6F20 6D61 6B65                
0x00E0  2061 2074 7970 6520 7370 6563 696D 656E 2062 6F6F 6B2E 200A 4974 2068 6173 2073                
0x0100  7572 7669 7665 6420 6E6F 7420 6F6E 6C79 2066 6976 6520 6365 6E74 7572 6965 732C                
0x0120  2062 7574 2061 6C73 6F20 7468 6520 6C65 6170 2069 6E74 6F20 656C 6563 7472 6F6E                
0x0140  6963 2074 7970 6573 6574 7469 6E67 2C20 7265 6D61 696E 696E 6720 6573 7365 6E74                
0x0160  6961 6C6C 7920 756E 6368 616E 6765 642E 200A 4974 2077 6173 2070 6F70 756C 6172                
0x0180  6973 6564 2069 6E20 7468 6520 3139 3630 7320 7769 7468 2074 6865 2072 656C 6561
0x01A0  7365 206F 6620 4C65 7472 6173 6574 2073 6865 6574 7320 636F 6E74 6169 6E69 6E67                
0x01C0  204C 6F72 656D 2049 7073 756D 2070 6173 7361 6765 732C 2061 6E64 206D 6F72 6520                
0x01E0  7265 6365 6E74 6C79 2077 6974 6820 6465 736B 746F 7020 7075 626C 6973 6869 6E67                
0x0200  2073 6F66 7477 6172 6520 6C69 6B65 2041 6C64 7573 2050 6167 654D 616B 6572 2069                
0x0220  6E63 6C75 6469 6E67 2076 6572 7369 6F6E 7320 6F66 204C 6F72 656D 2049 7073 756D                
0x0240  2E0A FFFF FFFF FFFF FFFF FFFF FFFF FFFF FFFF FFFF FFFF FFFF FFFF FFFF FFFF FFFF
```

The terminal recording below shows the complete sequence: reading the chip's manufacturer and device IDs, erasing a sector, checking the erased bytes, displaying the text file, writing it, and reading the contents back. This recording uses firmware `v1.53` and serial port `/dev/cu.usbserial-110`.

<div id="demo"></div>
<script>AsciinemaPlayer.create('./images/demo.cast', document.getElementById('demo'));</script>

*Terminal demo: chip identification, sector erase, text-file programming, and readback.*

The next step is to program a Z80 ROM image into the chip and connect it to the Z80 computer.
